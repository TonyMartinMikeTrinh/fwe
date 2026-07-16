# Startet alle FlightMeet-Microservices lokal (je eigener Port, geteiltes Framework).
# Danach das Frontend separat:  cd flightmeet-react ; npm run dev
# Stoppen:  Get-Process php | Stop-Process -Force
$ErrorActionPreference = 'Stop'
$root    = Split-Path -Parent $PSScriptRoot
$rewrite = Join-Path $root 'vendor/codeigniter4/framework/system/rewrite.php'

$services = [ordered]@{
  'gateway'     = @{ docroot = 'public';                      port = 8080 }
  'flugtreffen' = @{ docroot = 'services/flugtreffen/public'; port = 8081 }
  'nachrichten' = @{ docroot = 'services/nachrichten/public'; port = 8082 }
  'personen'    = @{ docroot = 'services/personen/public';    port = 8083 }
  'umsaetze'    = @{ docroot = 'services/umsaetze/public';    port = 8084 }
}

foreach ($name in $services.Keys) {
  $s       = $services[$name]
  $docroot = Join-Path $root $s.docroot
  Start-Process php -ArgumentList @('-S', "127.0.0.1:$($s.port)", '-t', $docroot, $rewrite) -WorkingDirectory $root -WindowStyle Hidden
  Write-Host ("{0,-12} -> http://127.0.0.1:{1}" -f $name, $s.port)
}

Write-Host "`nAlle Services laufen. Frontend: cd flightmeet-react ; npm run dev"
Write-Host "Stoppen: Get-Process php | Stop-Process -Force"
