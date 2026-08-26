$ErrorActionPreference = 'Stop'

$repositoryRoot = [System.IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
$buildRoot = [System.IO.Path]::GetFullPath((Join-Path $repositoryRoot 'build'))
$packageRoot = Join-Path $buildRoot 'customer-reviews-manager'
$zipPath = Join-Path $buildRoot 'customer-reviews-manager.zip'

if (-not $buildRoot.StartsWith($repositoryRoot + [System.IO.Path]::DirectorySeparatorChar, [System.StringComparison]::OrdinalIgnoreCase)) {
    throw "Refusing to build outside the repository: $buildRoot"
}

if (Test-Path -LiteralPath $buildRoot) {
    Remove-Item -LiteralPath $buildRoot -Recurse -Force
}

New-Item -ItemType Directory -Path $packageRoot | Out-Null

foreach ($file in @('customer-reviews-manager.php', 'readme.txt', 'LICENSE')) {
    Copy-Item -LiteralPath (Join-Path $repositoryRoot $file) -Destination $packageRoot
}

foreach ($directory in @('assets', 'includes', 'templates')) {
    Copy-Item -LiteralPath (Join-Path $repositoryRoot $directory) -Destination $packageRoot -Recurse
}

Compress-Archive -LiteralPath $packageRoot -DestinationPath $zipPath -CompressionLevel Optimal
Write-Output $zipPath
