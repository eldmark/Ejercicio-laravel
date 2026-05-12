param(
    [bool]$Seed = $false,
    [switch]$Fresh
)

$ErrorActionPreference = 'Stop'

function Invoke-Checked {
    param(
        [scriptblock]$Command,
        [string]$ErrorMessage
    )

    & $Command
    if ($LASTEXITCODE -ne 0) {
        throw $ErrorMessage
    }
}

function Ensure-EnvVar {
    param(
        [string]$Path,
        [string]$Key,
        [string]$Value
    )

    $content = Get-Content $Path -Raw
    $escapedKey = [regex]::Escape($Key)

    if ($content -notmatch "(?m)^$escapedKey=") {
        Add-Content -Path $Path -Value "`n$Key=$Value"
        Write-Host "Agregado $Key=$Value en .env"
    }
}

function Set-EnvVar {
    param(
        [string]$Path,
        [string]$Key,
        [string]$Value
    )

    $content = Get-Content $Path -Raw
    $escapedKey = [regex]::Escape($Key)

    if ($content -match "(?m)^$escapedKey=") {
        $newContent = [regex]::Replace($content, "(?m)^$escapedKey=.*$", "$Key=$Value")
        Set-Content -Path $Path -Value $newContent
    } else {
        Add-Content -Path $Path -Value "`n$Key=$Value"
    }
}

function Get-EnvVar {
    param(
        [string]$Path,
        [string]$Key,
        [string]$DefaultValue
    )

    $line = Select-String -Path $Path -Pattern "^$([regex]::Escape($Key))=" | Select-Object -First 1
    if ($null -eq $line) {
        return $DefaultValue
    }

    return ($line.Line -replace "^$([regex]::Escape($Key))=", "")
}

function Test-PortInUse {
    param([int]$Port)

    $result = netstat -ano | Select-String ":$Port\s"
    return $null -ne $result
}

function Get-FreePort {
    param(
        [int]$Preferred,
        [int[]]$Candidates
    )

    if (-not (Test-PortInUse -Port $Preferred)) {
        return $Preferred
    }

    foreach ($candidate in $Candidates) {
        if (-not (Test-PortInUse -Port $candidate)) {
            return $candidate
        }
    }

    throw "No hay puertos libres en la lista: $($Candidates -join ', ')"
}

Write-Host "[1/7] Verificando archivo .env..."
if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host "Archivo .env creado desde .env.example"
}

Ensure-EnvVar -Path ".env" -Key "WWWGROUP" -Value "1000"
Ensure-EnvVar -Path ".env" -Key "WWWUSER" -Value "1000"

$appPortCurrent = [int](Get-EnvVar -Path ".env" -Key "APP_PORT" -DefaultValue "80")
$vitePortCurrent = [int](Get-EnvVar -Path ".env" -Key "VITE_PORT" -DefaultValue "5174")
$dbPortCurrent = [int](Get-EnvVar -Path ".env" -Key "FORWARD_DB_PORT" -DefaultValue "3310")

$appPort = Get-FreePort -Preferred $appPortCurrent -Candidates @(80, 8080, 8081, 8082)
$vitePort = Get-FreePort -Preferred $vitePortCurrent -Candidates @(5174, 5175, 5176, 5177)
$dbPort = Get-FreePort -Preferred $dbPortCurrent -Candidates @(3310, 3311, 3312, 3313)

Set-EnvVar -Path ".env" -Key "WWWGROUP" -Value "1000"
Set-EnvVar -Path ".env" -Key "WWWUSER" -Value "1000"
Set-EnvVar -Path ".env" -Key "APP_PORT" -Value "$appPort"
Set-EnvVar -Path ".env" -Key "VITE_PORT" -Value "$vitePort"
Set-EnvVar -Path ".env" -Key "FORWARD_DB_PORT" -Value "$dbPort"

Write-Host "Puertos seleccionados -> APP:$appPort VITE:$vitePort MYSQL:$dbPort"

Write-Host "[2/7] Levantando contenedores Docker..."
Invoke-Checked -Command { docker compose down --remove-orphans | Out-Null } -ErrorMessage "No se pudo detener el stack Docker previo"
Invoke-Checked -Command { docker compose up -d --build } -ErrorMessage "No se pudo levantar Docker Compose"

Write-Host "[3/7] Instalando dependencias PHP..."
Invoke-Checked -Command { docker compose exec -T laravel.test composer install --no-interaction } -ErrorMessage "Fallo composer install dentro del contenedor"

Write-Host "[4/7] Configurando app Laravel..."
Invoke-Checked -Command { docker compose exec -T laravel.test php artisan key:generate --force } -ErrorMessage "No se pudo generar APP_KEY"
Invoke-Checked -Command { docker compose exec -T laravel.test php artisan optimize:clear } -ErrorMessage "No se pudo limpiar cache de Laravel"

Write-Host "[5/7] Ejecutando migraciones..."
if ($Fresh) {
    Invoke-Checked -Command { docker compose exec -T laravel.test php artisan migrate:fresh --force } -ErrorMessage "Fallo migrate:fresh"
} else {
    Invoke-Checked -Command { docker compose exec -T laravel.test php artisan migrate --force } -ErrorMessage "Fallo migrate"
}

if ($Seed) {
    Write-Host "[6/7] Ejecutando seeders..."
    Invoke-Checked -Command { docker compose exec -T laravel.test php artisan db:seed --force } -ErrorMessage "Fallo db:seed"
} else {
    Write-Host "[6/7] Seeders omitidos"
}

Write-Host "[7/7] Instalando dependencias Node y levantando Vite..."
Invoke-Checked -Command { docker compose exec -T laravel.test npm install } -ErrorMessage "Fallo npm install"
Invoke-Checked -Command { docker compose exec -d laravel.test sh -lc "npm run dev -- --host 0.0.0.0 --port $vitePort" } -ErrorMessage "No se pudo iniciar Vite"

Write-Host ""
Write-Host "Proyecto listo."
Write-Host "Aplicacion: http://localhost:$appPort"
Write-Host "Vite:       http://localhost:$vitePort"
Write-Host "MySQL host: localhost:$dbPort"
