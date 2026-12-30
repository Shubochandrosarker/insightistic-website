param(
	[Parameter(Mandatory = $true)]
	[string] $OutputPath
)

$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing

$outputDirectory = Split-Path -Parent $OutputPath
if (-not (Test-Path -LiteralPath $outputDirectory)) {
	New-Item -ItemType Directory -Path $outputDirectory -Force | Out-Null
}
if (Test-Path -LiteralPath $OutputPath) {
	throw "Refusing to overwrite existing share image: $OutputPath"
}

function New-CardBrush([string] $HexColor) {
	return [System.Drawing.SolidBrush]::new([System.Drawing.ColorTranslator]::FromHtml($HexColor))
}

function Fill-RoundedRectangle($Graphics, [System.Drawing.RectangleF] $Rectangle, [float] $Radius, [string] $HexColor) {
	$diameter = $Radius * 2
	$path = [System.Drawing.Drawing2D.GraphicsPath]::new()
	$path.AddArc($Rectangle.X, $Rectangle.Y, $diameter, $diameter, 180, 90)
	$path.AddArc($Rectangle.Right - $diameter, $Rectangle.Y, $diameter, $diameter, 270, 90)
	$path.AddArc($Rectangle.Right - $diameter, $Rectangle.Bottom - $diameter, $diameter, $diameter, 0, 90)
	$path.AddArc($Rectangle.X, $Rectangle.Bottom - $diameter, $diameter, $diameter, 90, 90)
	$path.CloseFigure()
	$brush = New-CardBrush $HexColor
	$Graphics.FillPath($brush, $path)
	$brush.Dispose()
	$path.Dispose()
}

function Draw-CardText($Graphics, [string] $Text, [System.Drawing.Font] $Font, [string] $HexColor, [float] $X, [float] $Y) {
	$brush = New-CardBrush $HexColor
	$Graphics.DrawString($Text, $Font, $brush, $X, $Y, [System.Drawing.StringFormat]::GenericTypographic)
	$brush.Dispose()
}

$bitmap = [System.Drawing.Bitmap]::new(1200, 630, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
$graphics = [System.Drawing.Graphics]::FromImage($bitmap)
$graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$graphics.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
$graphics.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
$graphics.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::AntiAliasGridFit

$background = [System.Drawing.Drawing2D.LinearGradientBrush]::new(
	[System.Drawing.Rectangle]::new(0, 0, 1200, 630),
	[System.Drawing.ColorTranslator]::FromHtml('#f5f2ea'),
	[System.Drawing.ColorTranslator]::FromHtml('#e5f4ef'),
	0
)
$graphics.FillRectangle($background, 0, 0, 1200, 630)
$background.Dispose()

$brandStripe = [System.Drawing.Drawing2D.LinearGradientBrush]::new(
	[System.Drawing.Rectangle]::new(0, 0, 1200, 9),
	[System.Drawing.ColorTranslator]::FromHtml('#12c8b9'),
	[System.Drawing.ColorTranslator]::FromHtml('#1487db'),
	0
)
$graphics.FillRectangle($brandStripe, 0, 0, 1200, 9)
$brandStripe.Dispose()

$gridPen = [System.Drawing.Pen]::new([System.Drawing.Color]::FromArgb(18, 13, 40, 62), 1)
for ($x = 0; $x -le 1200; $x += 40) { $graphics.DrawLine($gridPen, $x, 10, $x, 630) }
for ($y = 10; $y -le 630; $y += 40) { $graphics.DrawLine($gridPen, 0, $y, 1200, $y) }
$gridPen.Dispose()

# Use the existing first-party brand mark.
$brandMark = [System.Drawing.Image]::FromFile((Join-Path $PSScriptRoot '..\assets\images\insightistic-icon.png'))
$graphics.DrawImage($brandMark, 73, 63, 36, 36)
$brandMark.Dispose()

$fontBrand = [System.Drawing.Font]::new('Segoe UI', 27, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontMicro = [System.Drawing.Font]::new('Segoe UI', 10, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontTitle = [System.Drawing.Font]::new('Segoe UI', 53, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontTitleAccent = [System.Drawing.Font]::new('Segoe UI', 61, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontBody = [System.Drawing.Font]::new('Segoe UI', 19, [System.Drawing.FontStyle]::Regular, [System.Drawing.GraphicsUnit]::Pixel)
$fontPill = [System.Drawing.Font]::new('Segoe UI', 12, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontPanelHeading = [System.Drawing.Font]::new('Segoe UI', 24, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontPanelTitle = [System.Drawing.Font]::new('Segoe UI', 15, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fontPanelCopy = [System.Drawing.Font]::new('Segoe UI', 14, [System.Drawing.FontStyle]::Regular, [System.Drawing.GraphicsUnit]::Pixel)

Draw-CardText $graphics 'Insightistic' $fontBrand '#14253d' 121 63
Draw-CardText $graphics 'AI BUSINESS MANAGER' $fontMicro '#536b7a' 123 91
Draw-CardText $graphics 'Your business,' $fontTitle '#12243b' 72 166
Draw-CardText $graphics 'reconciled.' $fontTitleAccent '#087a77' 72 224
Draw-CardText $graphics 'Connect the signals. Understand what changed.' $fontBody '#405466' 75 321
Draw-CardText $graphics 'Choose a clear next step with Agent JOLLEY.' $fontBody '#405466' 75 351

$pillData = @(
	@{ Text = 'SEARCH'; Width = 99 },
	@{ Text = 'SITE HEALTH'; Width = 137 },
	@{ Text = 'REVENUE'; Width = 110 }
)
$left = 74
foreach ($pill in $pillData) {
	$rect = [System.Drawing.RectangleF]::new($left, 420, $pill.Width, 38)
	Fill-RoundedRectangle $graphics $rect 19 '#e0f4ee'
	Draw-CardText $graphics $pill.Text $fontPill '#17645e' ($left + 15) 431
	$left += $pill.Width + 11
}

# A compact dashboard illustration uses category labels without invented metrics.
$panelRect = [System.Drawing.RectangleF]::new(658, 83, 478, 468)
$panelBrush = [System.Drawing.Drawing2D.LinearGradientBrush]::new(
	[System.Drawing.Rectangle]::new(658, 83, 478, 468),
	[System.Drawing.ColorTranslator]::FromHtml('#10213b'),
	[System.Drawing.ColorTranslator]::FromHtml('#1b3552'),
	40
)
$panelPath = [System.Drawing.Drawing2D.GraphicsPath]::new()
$panelPath.AddArc(658, 83, 56, 56, 180, 90)
$panelPath.AddArc(1080, 83, 56, 56, 270, 90)
$panelPath.AddArc(1080, 495, 56, 56, 0, 90)
$panelPath.AddArc(658, 495, 56, 56, 90, 90)
$panelPath.CloseFigure()
$graphics.FillPath($panelBrush, $panelPath)
$panelBrush.Dispose()
$panelPath.Dispose()

Draw-CardText $graphics 'BUSINESS SNAPSHOT' $fontMicro '#84dacf' 694 116
Draw-CardText $graphics 'Signals connected' $fontPanelHeading '#f7f8f3' 694 145
$rows = @(
	@{ Title = 'Search visibility'; Tag = 'SEARCH'; Color = '#55d6c1' },
	@{ Title = 'Website health'; Tag = 'SITE'; Color = '#7fb0ff' },
	@{ Title = 'Store performance'; Tag = 'COMMERCE'; Color = '#92dca9' }
)
for ($i = 0; $i -lt $rows.Count; $i++) {
	$y = 204 + ($i * 64)
	Fill-RoundedRectangle $graphics ([System.Drawing.RectangleF]::new(690, $y, 411, 49)) 13 '#1d3652'
	$dot = New-CardBrush $rows[$i].Color
	$graphics.FillEllipse($dot, 706, $y + 17, 14, 14)
	$dot.Dispose()
	Draw-CardText $graphics $rows[$i].Title $fontPanelTitle '#eff4f3' 731 ($y + 13)
	Draw-CardText $graphics $rows[$i].Tag $fontMicro '#9db3c9' 1010 ($y + 16)
}
Draw-CardText $graphics 'AGENT JOLLEY' $fontMicro '#b7c8d8' 694 415
Draw-CardText $graphics 'What changed, and why it matters' $fontPanelTitle '#f5f7f4' 694 440
Draw-CardText $graphics 'Evidence first. A next step for your review.' $fontPanelCopy '#b8c9d7' 694 470
$accent = New-CardBrush '#0cc6b5'
$center = New-CardBrush '#ffffff'
$graphics.FillEllipse($accent, 1060, 504, 20, 20)
$graphics.FillEllipse($center, 1067, 511, 6, 6)
$accent.Dispose()
$center.Dispose()

Draw-CardText $graphics 'INSIGHTISTIC.COM' $fontMicro '#486476' 75 579
Draw-CardText $graphics 'AI business intelligence for teams' $fontMicro '#486476' 884 579

$bitmap.Save($OutputPath, [System.Drawing.Imaging.ImageFormat]::Png)
$graphics.Dispose()
$bitmap.Dispose()
foreach ($font in @($fontBrand, $fontMicro, $fontTitle, $fontTitleAccent, $fontBody, $fontPill, $fontPanelHeading, $fontPanelTitle, $fontPanelCopy)) {
	$font.Dispose()
}

Write-Output "Created 1200x630 PNG share image at $OutputPath"

