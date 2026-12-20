Full AI GENERATED Platform!

Use with caution and at own risk

Dostępna w językach polskim i angielskim (przełącznik PL / EN w górnym pasku).


**Polski** | [English](README.en.md)

# CppQuest

Interaktywna akademia **C++** w przeglądarce: **49 lekcji, 11 modułów, prawdziwy kompilator, edytor kodu i testy, które od razu sprawdzają rozwiązanie**. Bez filmów, bez konta i bez zewnętrznych zależności frontendu — całość działa lokalnie.

## Języki (PL / EN)

- Przełącznik **PL | EN** w górnym pasku zmienia interfejs i treść lekcji bez przeładowania strony.
- Wybrany język zapisuje się w `localStorage` pod kluczem `cppquest-lang`; można też wymusić język parametrem `?lang=en` lub `?lang=pl`.
- Polskie i angielskie zestawy treści (49 lekcji, 11 modułów) są ładowane odpowiednio z `content/modules/` i `content/modules/en/`; backend przełącza język parametrem `lang` w wywołaniach API (`bootstrap`, `run`, `playground`, `solution`, `health`).
- Postęp, osiągnięcia i ustawienia (`cppquest:v1`) są wspólne dla obu języków.
- Wersja angielska obejmuje wszystkie lekcje, zadania, podpowiedzi, komunikaty testów oraz interfejs.

## Co znajdziesz w środku

- **Ścieżka od zera do architektury** — kompilacja i typy, funkcje, struktury, STL, pamięć i wskaźniki, OOP, dziedziczenie, szablony, wyjątki, pliki, współbieżność oraz architektura.
- **Moduł nowoczesnego C++** — structured bindings i `std::optional` (C++17), koncepty, ranges i `std::span` (C++20), `std::format`, `std::expected` i `std::print` (C++23) oraz kierunki C++26.
- **Prawdziwa kompilacja** — każdy test kompiluje kod przez dostępny kompilator (GCC, Clang lub MSVC) i uruchamia gotowy program w osobnym katalogu.
- **Testy zamiast oceniania na oko** — porównanie standardowego wyjścia (stdin → stdout) oraz testy źródłowe sprawdzające wymagane konstrukcje języka.
- **Postęp w przeglądarce** — XP, poziomy, serie nauki, statystyki, osiągnięcia i ręcznie zapisywane rozwiązania (`localStorage`).
- **Playground** — dowolny kod C++, dane wejściowe `stdin` i wybór standardu języka (C++11–C++23).
- **Tryb ciemny i jasny**, wyszukiwarka `Ctrl+K`, skróty klawiszowe i pełna obsługa urządzeń mobilnych.
- **Zero CDN** — CodeMirror, fonty i cały interfejs są serwowane lokalnie.

## Wymagania

- **PHP 8.4+** (CLI) z rozszerzeniem `mbstring`.
- **Kompilator C++** — wystarczy jeden z:
  - Visual Studio 2022 z obciążeniem „Programowanie aplikacji desktopowych w C++” (MSVC),
  - MinGW-w64 (`g++` w `PATH`),
  - LLVM (`clang++` w `PATH`).
- Windows, macOS lub Linux. Nie potrzeba Composera ani Node.js.

Sprawdź środowisko:

```powershell
php -v
php -r "require 'app/bootstrap.php'; var_export(App\CppCompiler::info());"
```

## Uruchomienie

W katalogu `cppquest`:

```powershell
# PowerShell
.\start.ps1
```

```bat
:: cmd.exe
start.bat
```

Serwer wystartuje pod adresem **http://127.0.0.1:8124**. Inny port wybierzesz tak:

```powershell
.\start.ps1 -Port 9000
```

```bat
start.bat 9000
```

Ręcznie (bez skryptów):

```powershell
php -S 127.0.0.1:8124 -t public
```

> Otwieraj aplikację przez `http://127.0.0.1:8124/`, a nie przez `file://`. Kompilacja i testy wymagają API działającego po stronie serwera.

## Jak to działa

```
cppquest/
├── app/                    logika aplikacji (bez frameworka)
│   ├── bootstrap.php       ścieżki, autoloader, konfiguracja
│   ├── CppCompiler.php     detekcja toolchainu i kompilacja
│   ├── Sandbox.php         uruchamianie procesów, limity, katalogi robocze
│   ├── ExerciseRunner.php  kompilacja raz + testy output/source
│   ├── Curriculum.php      ładowanie i porządkowanie treści
│   └── Highlighter.php     podświetlanie składni C++ w treści lekcji
├── content/
│   ├── curriculum.php      manifest ścieżki nauki
│   └── modules/            11 modułów z 49 lekcjami
├── public/
│   ├── index.php           powłoka SPA
│   ├── api.php             endpointy JSON
│   └── assets/             CSS, JS (ES modules), CodeMirror, fonty
├── scripts/
│   ├── compiler-info.php   wypisuje wykryty kompilator (używane przez start.ps1)
│   └── validate.php        walidacja całego programu nauczania
└── storage/                cache toolchainu, logi i katalogi uruchomień
```

- **Backend** to czysty PHP: brak zależności, prosty autoloader i endpointy API (`bootstrap`, `run`, `playground`, `solution`, `health`).
- **Frontend** to waniliowe ES modules: routing po hashu, widoki, edytor CodeMirror i własny system komponentów.
- **Postęp** jest zapisywany wyłącznie lokalnie w przeglądarce. Serwer nie przechowuje danych użytkownika.

### Standardy języka

Rdzeń kursu to **C++11**. MSVC nie udostępnia przełącznika `/std:c++11`, dlatego dla lekcji C++11 używany jest `/std:c++14` — C++14 jest nadzbiorem C++11 i nie zmienia semantyki używanych konstrukcji. Lekcje nowoczesne mają własny standard (`c++17`, `c++20`, `c++23`), a kompilator dobiera odpowiednią flagę.

### API

| Endpoint | Opis |
| --- | --- |
| `GET api.php?action=bootstrap` | moduły, lekcje, statystyki i informacje o kompilatorze (bez rozwiązań) |
| `POST api.php?action=run` | kompilacja i testy lekcji dla przesłanego kodu |
| `POST api.php?action=playground` | swobodna kompilacja i uruchomienie kodu |
| `POST api.php?action=solution` | rozwiązanie wzorcowe po ukończeniu lekcji |
| `GET api.php?action=health` | diagnostyka środowiska i toolchainu |

## Piaskownica

Kod użytkownika nie jest interpretowany przez PHP — jest kompilowany do programu natywnego i uruchamiany w osobnym procesie. Każde uruchomienie otrzymuje:

- własny katalog roboczy w `storage/runs`,
- limit czasu kompilacji **25 s** i działania programu **3–4 s** (z awaryjnym `taskkill`),
- limit przechwyconego wyjścia **128 kB**,
- kontrolę kodu pod kątem wywołań procesów (`system`, `popen`, `CreateProcess`, `ShellExecute`) i gniazd sieciowych,
- sanityzację ścieżek w komunikatach kompilatora.

To wystarcza do bezpiecznej nauki na własnym komputerze, ale **nie jest pełną piaskownicą do publicznego hostingu nieznanych użytkowników**. Program natywny ma dostęp do systemu — przy wdrożeniu produkcyjnym użyj kontenera lub maszyny wirtualnej z dodatkowymi ograniczeniami.

## Dodawanie treści

Lekcje są zwykłymi plikami PHP zwracającymi tablice. Nowy moduł wystarczy dodać do `content/modules/` — manifest wczytuje wszystkie pliki `*.php` w kolejności nazw. Każda lekcja zawiera cele, treść teoretyczną, zadanie, kod startowy, podpowiedzi, rozwiązanie i testy (`output` lub `source`).

Test `output` ma pola `stdin`, `expect`, opcjonalnie `match` (`exact`, `contains`, `regex`) oraz `exitCode`. Test `source` przyjmuje wyrażenie regularne `pattern` i komunikat `message`.

Po zmianach uruchom walidator:

```powershell
php scripts/validate.php
```

Walidator sprawdza strukturę modułów, unikalność identyfikatorów, kompletność pól, to czy rozwiązania wzorcowe przechodzą wszystkie testy, oraz czy kod startowy się kompiluje i nie przechodzi testów. Poprawny wynik kończy się podsumowaniem `Sprawdzone: 49 · błędy: 0 · ostrzeżenia: 0`.

## Skróty klawiszowe

| Skrót | Działanie |
| --- | --- |
| `Ctrl+K` / `Cmd+K` | wyszukiwarka lekcji i modułów |
| `Ctrl+Enter` / `Cmd+Enter` | kompilacja i testy w lekcji lub playgroundzie |
| `Ctrl+Shift+L` | przełącz motyw |
| `Esc` | zamknij okno lub wyszukiwarkę |

## Licencja i uwagi

Projekt edukacyjny. Treść lekcji i kod aplikacji możesz swobodnie rozwijać na własne potrzeby. Postęp trzymany w `localStorage` zniknie po wyczyszczeniu danych witryny — w Ustawieniach możesz go wyeksportować do pliku JSON i zaimportować na innym urządzeniu.
