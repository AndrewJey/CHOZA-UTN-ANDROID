# CHOZA (UTN Android)

Personal workspace from the UTN Android / mobile development coursework: the **CHOZA** .NET MAUI app, a PHP + MySQL REST API exercise, and the reference material used along the way.

> Private repository. Reference books and course material belong to their respective authors and publishers and are kept here only as a personal backup.

## Contents

| Folder | What it is |
| --- | --- |
| [`CHOZA/`](CHOZA/) | .NET MAUI Blazor Hybrid app (`CHOZA.sln`) targeting Android, iOS, Mac Catalyst and Windows. |
| [`crear.un.api.rest.con.php.y.mysql/`](crear.un.api.rest.con.php.y.mysql/) | "Crear un API REST con PHP y MySQL" exercise: `api/` source, `sql.sql` schema, and the course archive. |
| [`getting_good_with_php/`](getting_good_with_php/) | *Getting Good with PHP* (Andrew Burgess) book and its `examples/` scripts. |
| [`Ebooks/`](Ebooks/) | Reference ebooks (PHP, JavaScript, Android, Laravel, etc.). |
| [`Zips/`](Zips/) | Original downloaded archives of books and code samples. |

## CHOZA app

### Requirements

- .NET 9 SDK with the MAUI workload: `dotnet workload install maui`
- Visual Studio 2022 (17.12+) with the *.NET Multi-platform App UI* workload, or the .NET CLI
- Android SDK (API 24+) for the Android target

### Run

```bash
cd CHOZA
dotnet build -t:Run -f net9.0-android
```

Or open `CHOZA/CHOZA.sln` in Visual Studio and pick the target device.

### Structure

```text
CHOZA/
├── Components/        # Blazor components (Layout, Pages, Routes)
├── Platforms/         # Platform-specific code (Android, iOS, MacCatalyst, Windows, Tizen)
├── Resources/         # App icon, splash, fonts, images, raw assets
├── wwwroot/           # Blazor WebView host page and CSS
├── MauiProgram.cs     # App bootstrap and DI
└── MainPage.xaml      # BlazorWebView host
```

## PHP REST API

1. Import `crear.un.api.rest.con.php.y.mysql/api/sql.sql` into MySQL.
2. Fill the connection values in `api/load.php` (`$mysql_user`, `$mysql_password`, `$mysql_host`, ...). Do not commit real credentials.
3. Serve the `api/` folder with any PHP server, for example `php -S localhost:8000 -t api`.

## Large files (Git LFS)

Videos (`*.wmv`, `*.mp4`) are stored with [Git LFS](https://git-lfs.com) because they exceed GitHub's 100 MB per-file limit. Install it once before cloning so the real files are downloaded instead of pointer files:

```bash
git lfs install
git clone https://github.com/AndrewJey/CHOZA-UTN-ANDROID.git
```

## Not tracked

See [`.gitignore`](.gitignore): build output (`bin/`, `obj/`, `.vs/`) and OS/editor metadata.
