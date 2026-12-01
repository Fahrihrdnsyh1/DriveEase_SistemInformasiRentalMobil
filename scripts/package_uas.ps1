<#
.SYNOPSIS
    Skrip Otomatis Ekspor Database Bersih (.sql) & Paket Source Code (.zip) untuk Pengumpulan UAS & Deployment cPanel.
.DESCRIPTION
    Menghasilkan file di folder dist_uas/:
      - UAS_07TPLP002_231011402053_FAHRI-HARDIANSYAH.sql
      - UAS_07TPLP002_231011402053_FAHRI-HARDIANSYAH.zip (tanpa .git, node_modules, .env lokal, log/session sementara)
.EXAMPLE
    .\scripts\package_uas.ps1
    .\scripts\package_uas.ps1 -SqlOnly
#>
param(
    [string]$DbHost = "127.0.0.1",
    [string]$DbUser = "root",
    [string]$DbPassword = "",
    [string]$DbName = "db_rental_mobil",
    [string]$MysqlDumpPath = "C:\xampp\mysql\bin\mysqldump.exe",
    [switch]$SqlOnly,
    [switch]$ZipOnly
)

$ErrorActionPreference = "Stop"

$ProjectRoot = Split-Path -Parent $PSScriptRoot
$DistDir = Join-Path $ProjectRoot "dist_uas"
$BaseName = "UAS_07TPLP002_231011402053_FAHRI-HARDIANSYAH"
$SqlOutput = Join-Path $DistDir "$BaseName.sql"
$ZipOutput = Join-Path $DistDir "$BaseName.zip"

New-Item -ItemType Directory -Force -Path $DistDir | Out-Null

# 1. EKSPOR DATABASE BERSIH (.sql)
if (-not $ZipOnly) {
    Write-Host "[1/2] Mengekspor database '$DbName' ke $SqlOutput ..." -ForegroundColor Cyan

    if (-not (Test-Path $MysqlDumpPath)) {
        $cmd = Get-Command mysqldump -ErrorAction SilentlyContinue
        if ($cmd) {
            $MysqlDumpPath = $cmd.Source
        } else {
            throw "mysqldump.exe tidak ditemukan di '$MysqlDumpPath'. Pastikan XAMPP MySQL terpasang."
        }
    }

    $dumpArgs = @(
        "-h", $DbHost,
        "-u", $DbUser,
        "--single-transaction",
        "--skip-add-locks",
        "--add-drop-table",
        "--default-character-set=utf8mb4",
        "--no-tablespaces",
        $DbName
    )

    if ($DbPassword -ne "") {
        $dumpArgs = @("-p$DbPassword") + $dumpArgs
    }

    $rawSql = & $MysqlDumpPath @dumpArgs
    if ($LASTEXITCODE -ne 0) {
        throw "mysqldump gagal dengan exit code $LASTEXITCODE. Pastikan service MySQL XAMPP berjalan."
    }

    # Normalisasi collation agar 100% kompatibel dengan phpMyAdmin cPanel (MariaDB & MySQL 8)
    $cleanSql = ($rawSql -join "`r`n") `
        -replace 'utf8mb4_0900_ai_ci', 'utf8mb4_unicode_ci' `
        -replace 'utf8mb4_uca1400_ai_ci', 'utf8mb4_unicode_ci'

    $header = @(
        "-- =============================================================",
        "-- DriveEase - Sistem Informasi Rental Mobil (RBAC Dinamis)",
        "-- Database Export: $DbName",
        "-- Generated: $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')",
        "-- Kompatibel: XAMPP MariaDB & cPanel phpMyAdmin",
        "-- =============================================================",
        "SET SQL_MODE = `"NO_AUTO_VALUE_ON_ZERO`";",
        "SET NAMES utf8mb4;",
        ""
    ) -join "`r`n"

    [System.IO.File]::WriteAllText($SqlOutput, $header + $cleanSql + "`r`n", (New-Object System.Text.UTF8Encoding($false)))
    $sqlSizeKb = [Math]::Round((Get-Item $SqlOutput).Length / 1KB, 2)
    Write-Host "      OK -> $SqlOutput ($sqlSizeKb KB)" -ForegroundColor Green
}

# 2. PAKET SOURCE CODE (.zip) TANPA .git, node_modules, .env, dist_uas
if (-not $SqlOnly) {
    Write-Host "[2/2] Mengemas source code ke $ZipOutput ..." -ForegroundColor Cyan

    $StagingDir = Join-Path $env:TEMP ("driveease_pkg_" + [Guid]::NewGuid().ToString("N"))
    New-Item -ItemType Directory -Force -Path $StagingDir | Out-Null

    try {
        # Salin proyek secara bersih menggunakan robocopy (mengecualikan .git, node_modules, dist_uas, cache/log lokal)
        $excludeDirs = @(
            (Join-Path $ProjectRoot ".git"),
            (Join-Path $ProjectRoot "node_modules"),
            (Join-Path $ProjectRoot "dist_uas"),
            (Join-Path $ProjectRoot ".vscode"),
            (Join-Path $ProjectRoot ".idea"),
            (Join-Path $ProjectRoot ".phpunit.cache")
        )

        $roboArgs = @(
            $ProjectRoot,
            $StagingDir,
            "/E",
            "/NFL", "/NDL", "/NJH", "/NJS", "/NP",
            "/XD"
        ) + $excludeDirs + @(
            "/XF", ".env", ".env.backup", ".phpunit.result.cache", "*.log"
        )

        & robocopy @roboArgs | Out-Null
        if ($LASTEXITCODE -ge 8) {
            throw "Robocopy gagal dengan kode $LASTEXITCODE."
        }

        # Bersihkan file session & compiled views sementara agar ZIP bersih, tapi tetap pertahankan struktur foldernya
        $tempCleanDirs = @(
            "storage\framework\sessions",
            "storage\framework\views",
            "storage\framework\cache\data",
            "storage\logs"
        )
        foreach ($rel in $tempCleanDirs) {
            $full = Join-Path $StagingDir $rel
            if (Test-Path $full) {
                Get-ChildItem -Path $full -File | Where-Object { $_.Name -notin @(".gitignore", ".gitkeep") } | Remove-Item -Force -ErrorAction SilentlyContinue
            }
        }

        if (Test-Path $ZipOutput) {
            Remove-Item -Force $ZipOutput
        }

        Add-Type -AssemblyName System.IO.Compression.FileSystem
        [System.IO.Compression.ZipFile]::CreateFromDirectory($StagingDir, $ZipOutput, [System.IO.Compression.CompressionLevel]::Optimal, $false)

        $zipSizeMb = [Math]::Round((Get-Item $ZipOutput).Length / 1MB, 2)
        Write-Host "      OK -> $ZipOutput ($zipSizeMb MB)" -ForegroundColor Green
    }
    finally {
        if (Test-Path $StagingDir) {
            Remove-Item -Recurse -Force $StagingDir -ErrorAction SilentlyContinue
        }
    }
}

Write-Host ""
Write-Host "Selesai! Paket UAS tersimpan di folder: $DistDir" -ForegroundColor Yellow
