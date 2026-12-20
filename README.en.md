FULL AI GENERATED Platform!

Use with caution and at own risk

Available in Polish and English (PL / EN switcher in the top bar).

[Polski](README.md) | **English**

# CppQuest

Interactive **C++** academy in the browser: **49 lessons, 11 modules, a real compiler, a code editor and tests that check your solution immediately**. No videos, no account and no external frontend dependencies — everything runs locally.

## Languages (PL / EN)

- The **PL | EN** switcher in the top bar changes the interface and lesson content without reloading the page.
- The selected language is saved in `localStorage` under `cppquest-lang`; you can also force it with the `?lang=en` or `?lang=pl` query parameter.
- Polish and English content sets (49 lessons, 11 modules) are loaded from `content/modules/` and `content/modules/en/` respectively; the backend switches language with the `lang` parameter in API calls (`bootstrap`, `run`, `playground`, `solution`, `health`).
- Progress, achievements and settings (`cppquest:v1`) are shared between both languages.
- The English version covers all lessons, exercises, hints, test messages and the interface.

## What's inside

- **A path from zero to architecture** — compilation and types, functions, structs, STL, memory and pointers, OOP, inheritance, templates, exceptions, files, concurrency and architecture.
- **Modern C++ module** — structured bindings and `std::optional` (C++17), concepts, ranges and `std::span` (C++20), `std::format`, `std::expected` and `std::print` (C++23), plus C++26 directions.
- **Real compilation** — every test compiles the code with the available compiler (GCC, Clang or MSVC) and runs the resulting program in a separate directory.
- **Tests instead of eyeballing** — standard output comparison (stdin → stdout) and source tests that check required language constructs.
- **Progress in the browser** — XP, levels, streaks, statistics, achievements and manually saved solutions (`localStorage`).
- **Playground** — any C++ code, `stdin` input and a choice of language standard (C++11–C++23).
- **Dark and light mode**, `Ctrl+K` search, keyboard shortcuts and full mobile support.
- **Zero CDN** — CodeMirror, fonts and the whole interface are served locally.

## Requirements

- **PHP 8.4+** (CLI) with the `mbstring` extension.
- **A C++ compiler** — any one of:
  - Visual Studio 2022 with the "Desktop development with C++" workload (MSVC),
  - MinGW-w64 (`g++` in `PATH`),
  - LLVM (`clang++` in `PATH`).
- Windows, macOS or Linux. No Composer or Node.js required.

Check the environment:

```powershell
php -v
php -r "require 'app/bootstrap.php'; var_export(App\CppCompiler::info());"
```

## Running

In the `cppquest` directory:

```powershell
# PowerShell
.\start.ps1
```

```bat
:: cmd.exe
start.bat
```

The server starts at **http://127.0.0.1:8124**. To pick a different port:

```powershell
.\start.ps1 -Port 9000
```

```bat
start.bat 9000
```

Manually (without the scripts):

```powershell
php -S 127.0.0.1:8124 -t public
```

> Open the app via `http://127.0.0.1:8124/`, not through `file://`. Compilation and tests require the server-side API.

## How it works

```
cppquest/
├── app/                    application logic (no framework)
│   ├── bootstrap.php       paths, autoloader, configuration
│   ├── CppCompiler.php     toolchain detection and compilation
│   ├── Sandbox.php         process execution, limits, working directories
│   ├── ExerciseRunner.php  compile once + output/source tests
│   ├── Curriculum.php      loading and ordering content
│   └── Highlighter.php     C++ syntax highlighting in lesson content
├── content/
│   ├── curriculum.php      learning path manifest
│   └── modules/            11 modules with 49 lessons
├── public/
│   ├── index.php           SPA shell
│   ├── api.php             JSON endpoints
│   └── assets/             CSS, JS (ES modules), CodeMirror, fonts
├── scripts/
│   ├── compiler-info.php   prints the detected compiler (used by start.ps1)
│   └── validate.php        validates the whole curriculum
└── storage/                toolchain cache, logs and run directories
```

- **Backend** is plain PHP: no dependencies, a simple autoloader and API endpoints (`bootstrap`, `run`, `playground`, `solution`, `health`).
- **Frontend** is vanilla ES modules: hash routing, views, the CodeMirror editor and a custom component system.
- **Progress** is stored only locally in the browser. The server does not store any user data.

### Language standards

The core course is **C++11**. MSVC does not expose a `/std:c++11` switch, so `/std:c++14` is used for C++11 lessons — C++14 is a superset of C++11 and does not change the semantics of the constructs used. Modern lessons have their own standard (`c++17`, `c++20`, `c++23`), and the compiler picks the matching flag.

### API

| Endpoint | Description |
| --- | --- |
| `GET api.php?action=bootstrap` | modules, lessons, statistics and compiler info (no solutions) |
| `POST api.php?action=run` | compile and test a lesson for the submitted code |
| `POST api.php?action=playground` | free-form compilation and execution of code |
| `POST api.php?action=solution` | reference solution after completing a lesson |
| `GET api.php?action=health` | environment and toolchain diagnostics |

## Sandbox

User code is not interpreted by PHP — it is compiled into a native program and run in a separate process. Each run gets:

- its own working directory under `storage/runs`,
- a compilation timeout of **25 s** and a program timeout of **3–4 s** (with an emergency `taskkill`),
- a **128 kB** captured-output limit,
- code checks for process launches (`system`, `popen`, `CreateProcess`, `ShellExecute`) and network sockets,
- path sanitization in compiler messages.

This is enough for safe learning on your own computer, but **it is not a full sandbox for publicly hosting untrusted users**. A native program has access to the system — for production deployment use a container or a virtual machine with additional restrictions.

## Adding content

Lessons are plain PHP files returning arrays. To add a new module, put it in `content/modules/` — the manifest loads all `*.php` files in name order. Each lesson contains objectives, theory content, an exercise, starter code, hints, a solution and tests (`output` or `source`).

An `output` test has `stdin`, `expect`, optional `match` (`exact`, `contains`, `regex`) and `exitCode` fields. A `source` test takes a `pattern` regular expression and a `message`.

After changes, run the validator:

```powershell
php scripts/validate.php
```

The validator checks module structure, ID uniqueness, required fields, whether reference solutions pass all tests, and whether starter code compiles and does not pass the tests. A correct run ends with the summary `Sprawdzone: 49 · błędy: 0 · ostrzeżenia: 0`.

## Keyboard shortcuts

| Shortcut | Action |
| --- | --- |
| `Ctrl+K` / `Cmd+K` | lesson and module search |
| `Ctrl+Enter` / `Cmd+Enter` | compile and test in a lesson or the playground |
| `Ctrl+Shift+L` | toggle theme |
| `Esc` | close a modal or the search |

## License and notes

Educational project. You can freely develop the lesson content and application code for your own needs. Progress kept in `localStorage` disappears after clearing site data — you can export it to a JSON file in Settings and import it on another device.
