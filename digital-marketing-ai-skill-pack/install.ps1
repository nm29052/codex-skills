param(
    [string]$Destination
)

$ErrorActionPreference = 'Stop'
if (-not $Destination) {
    $codexHome = if ($env:CODEX_HOME) { $env:CODEX_HOME } else { Join-Path $HOME '.codex' }
    $Destination = Join-Path $codexHome 'skills'
}
$source = Join-Path $PSScriptRoot 'skills'
$skills = @(Get-ChildItem -LiteralPath $source -Directory | Sort-Object Name)
if (-not $skills.Count) { throw 'No skills found in the package.' }
[IO.Directory]::CreateDirectory($Destination) | Out-Null
$conflicts = @()

foreach ($skill in $skills) {
    $target = Join-Path $Destination $skill.Name
    $sourceEntry = Join-Path $skill.FullName 'SKILL.md'
    $targetEntry = Join-Path $target 'SKILL.md'
    if (Test-Path -LiteralPath $target) {
        if ((Test-Path -LiteralPath $targetEntry -PathType Leaf) -and
            ((Get-FileHash -LiteralPath $targetEntry).Hash -eq (Get-FileHash -LiteralPath $sourceEntry).Hash)) {
            Write-Output "Already installed: $($skill.Name)"
        } else {
            $conflicts += $skill.Name
        }
        continue
    }
    Copy-Item -LiteralPath $skill.FullName -Destination $target -Recurse
    Write-Output "Installed: $($skill.Name)"
}

if ($conflicts.Count) {
    throw "Name conflicts kept intact: $($conflicts -join ', ')"
}
