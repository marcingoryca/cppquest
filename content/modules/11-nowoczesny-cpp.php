<?php

declare(strict_types=1);

return [
    'id' => 'nowoczesny-cpp',
    'title' => 'Nowoczesny C++',
    'subtitle' => 'C++14, 17, 20, 23 i 26',
    'description' => 'Wyjdź poza C++11: structured bindings, koncepty, ranges, std::span, std::format i std::expected — z kompilacją w nowszych trybach.',
    'outcome' => 'Będziesz świadomie używać nowoczesnych udogodnień języka i wiedzieć, czego wymagać od kompilatora.',
    'level' => 'Ekspert',
    'color' => '#e879f9',
    'icon' => 'sparkles',
    'standard' => 'c++20',
    'lessons' => [
        [
            'id' => 'cpp17-udogodnienia',
            'title' => 'C++14 i C++17 w praktyce',
            'summary' => 'Structured bindings, std::optional i if constexpr.',
            'minutes' => 18,
            'xp' => 40,
            'standard' => 'c++17',
            'objectives' => [
                'Rozpakowywać pary i krotki przez structured bindings',
                'Wyrażać brak wartości przez std::optional',
                'Używać if constexpr do wyboru gałęzi w szablonie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++14 i C++17 dodały drobne, ale bardzo praktyczne udogodnienia. <strong>Structured bindings</strong> pozwalają rozpakować parę lub strukturę do nazwanych zmiennych. <strong>std::optional&lt;T&gt;</strong> modeluje wartość, która może nie istnieć — bez magicznych liczb i pustych wskaźników. <strong>if constexpr</strong> wybiera gałąź kodu na etapie kompilacji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'C++17: czytelniejszy kod',
                    'code' => <<<'CPP'
#include <iostream>
#include <optional>
#include <string>
#include <type_traits>
#include <utility>

std::optional<int> podziel(int a, int b) {
    if (b == 0) {
        return std::nullopt;
    }
    return a / b;
}

template <typename T>
std::string opis(T) {
    if constexpr (std::is_integral<T>::value) {
        return "liczba calkowita";
    } else {
        return "inny typ";
    }
}

int main() {
    auto [a, b] = std::pair<int, int>{10, 2};
    std::cout << a << ' ' << b << '\n';

    if (auto wynik = podziel(a, b)) {
        std::cout << "iloraz: " << *wynik << '\n';
    } else {
        std::cout << "brak wyniku\n";
    }

    std::cout << opis(5) << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>auto [a, b] = para;</code> tworzy dwie zmienne z pól pary.',
                        '<code>std::optional&lt;int&gt;</code> przechowuje albo wartość, albo <code>std::nullopt</code>.',
                        'Sprawdzenie <code>if (wynik)</code> konwertuje optional na <code>bool</code>; wartość czytasz przez <code>*wynik</code>.',
                        '<code>if constexpr</code> odrzuca nieaktywną gałąź jeszcze przed kompilacją.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Dlaczego nie wyjątek?',
                    'html' => 'Brak wyniku dzielenia przez zero bywa normalnym przypadkiem biznesowym, a nie awarią. <code>std::optional</code> komunikuje to w typie: wywołujący musi zdecydować, co zrobić z brakiem wartości.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Użyj structured bindings i std::optional do bezpiecznego dzielenia.',
                'instructions' => '<p>Napisz funkcję <code>std::optional&lt;int&gt; podziel(int a, int b)</code>, która zwraca <code>std::nullopt</code> dla <code>b == 0</code>. Wczytaj dwie liczby, rozpakuj je z pary przez structured bindings i wypisz:</p><pre class="inline-output">iloraz: 3</pre><p>Dla dzielenia przez zero:</p><pre class="inline-output">brak</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "7 2\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <optional>
#include <utility>

std::optional<int> podziel(int a, int b) {
    // Zwróć nullopt dla b == 0
    return std::nullopt;
}

int main() {
    int x;
    int y;
    std::cin >> x >> y;

    auto [a, b] = std::pair<int, int>{x, y};

    // Wywołaj podziel i wypisz wynik

    return 0;
}
CPP,
                'hints' => [
                    'W funkcji: <code>if (b == 0) return std::nullopt;</code>, a na końcu <code>return a / b;</code>.',
                    'Sprawdź <code>if (auto wynik = podziel(a, b))</code> i wypisz <code>*wynik</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <optional>
#include <utility>

std::optional<int> podziel(int a, int b) {
    if (b == 0) {
        return std::nullopt;
    }
    return a / b;
}

int main() {
    int x;
    int y;
    std::cin >> x >> y;

    auto [a, b] = std::pair<int, int>{x, y};

    if (auto wynik = podziel(a, b)) {
        std::cout << "iloraz: " << *wynik << '\n';
    } else {
        std::cout << "brak\n";
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '7 przez 2',
                        'mode' => 'output',
                        'stdin' => "7 2\n",
                        'expect' => 'iloraz: 3',
                    ],
                    [
                        'name' => 'Dzielenie przez zero',
                        'mode' => 'output',
                        'stdin' => "7 0\n",
                        'expect' => 'brak',
                    ],
                    [
                        'name' => 'Wynik ujemny',
                        'mode' => 'output',
                        'stdin' => "-9 4\n",
                        'expect' => 'iloraz: -2',
                    ],
                    [
                        'name' => 'Używa structured bindings',
                        'mode' => 'source',
                        'pattern' => '~auto\s*\[\s*a\s*,\s*b\s*\]~',
                        'message' => 'Rozpakuj parę przez auto [a, b].',
                    ],
                    [
                        'name' => 'Używa std::optional',
                        'mode' => 'source',
                        'pattern' => '~std::optional\s*<\s*int\s*>~',
                        'message' => 'Funkcja ma zwracać std::optional<int>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp20-koncepty',
            'title' => 'Koncepty i ranges (C++20)',
            'summary' => 'Ograniczenia szablonów i leniwe przetwarzanie zakresów.',
            'minutes' => 20,
            'xp' => 45,
            'standard' => 'c++20',
            'objectives' => [
                'Ograniczać szablon konceptem std::integral',
                'Budować potok ranges z filter i transform',
                'Iterować po wyniku bez tworzenia kopii kolekcji',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++20 wprowadził <strong>koncepty</strong> — nazwane wymagania na typy. Zamiast tajemniczych błędów szablonu kompilator mówi wprost, że typ nie spełnia <code>std::integral</code>. <strong>Ranges</strong> pozwalają łączyć operacje w potok: <code>dane | views::filter | views::transform</code>, bez ręcznych iteratorów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Koncept i potok ranges',
                    'code' => <<<'CPP'
#include <concepts>
#include <iostream>
#include <ranges>
#include <vector>

template <std::integral T>
T podwoj(T wartosc) {
    return wartosc * 2;
}

int main() {
    std::vector<int> liczby{1, 2, 3, 4, 5, 6};

    auto wynik = liczby
        | std::views::filter([](int n) { return n % 2 == 0; })
        | std::views::transform([](int n) { return n * 10; });

    for (int wartosc : wynik) {
        std::cout << wartosc << ' ';
    }
    std::cout << '\n' << podwoj(21) << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>template &lt;std::integral T&gt;</code> dopuszcza tylko typy całkowite.',
                        '<code>std::views::filter</code> przepuszcza elementy spełniające predykat.',
                        '<code>std::views::transform</code> przekształca każdy element.',
                        'Potok jest leniwy — elementy są liczone podczas iteracji, bez tworzenia wektora pośredniego.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Koncepty to dokumentacja',
                    'html' => 'Koncept opisuje kontrakt w kodzie, a nie w komentarzu. Czytelnik od razu wie, że funkcja przyjmuje typ całkowity. Kompilator zgłasza błąd przy wywołaniu, a nie w głębi rozwiniętego szablonu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Użyj konceptu std::integral i potoku ranges.',
                'instructions' => '<p>Wczytaj <code>n</code> oraz <code>n</code> liczb całkowitych. Zdefiniuj szablon <code>podwoj</code> ograniczony konceptem <code>std::integral</code>. Zbuduj potok, który wybiera liczby parzyste i mnoży je przez 10. Wypisz wynik w jednej linii, oddzielony spacjami:</p><pre class="inline-output">20 40 60</pre><p>Dla wejścia <code>1 2 3 4 5 6</code>. Na końcu wypisz <code>podwoj(21)</code> w drugiej linii.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "6\n1 2 3 4 5 6\n",
                'starterCode' => <<<'CPP'
#include <concepts>
#include <iostream>
#include <ranges>
#include <vector>

template <std::integral T>
T podwoj(T wartosc) {
    return wartosc * 2;
}

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    // Zbuduj potok filter + transform

    // Wypisz wynik i podwoj(21)

    return 0;
}
CPP,
                'hints' => [
                    'Potok: <code>liczby | std::views::filter(...) | std::views::transform(...)</code>.',
                    'Wypisz elementy pętlą <code>for (int wartosc : wynik)</code> ze spacją po każdym (poza ostatnim — możesz użyć licznika).',
                ],
                'solution' => <<<'CPP'
#include <concepts>
#include <iostream>
#include <ranges>
#include <vector>

template <std::integral T>
T podwoj(T wartosc) {
    return wartosc * 2;
}

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    auto wynik = liczby
        | std::views::filter([](int wartosc) { return wartosc % 2 == 0; })
        | std::views::transform([](int wartosc) { return wartosc * 10; });

    bool pierwszy = true;
    for (int wartosc : wynik) {
        if (!pierwszy) {
            std::cout << ' ';
        }
        std::cout << wartosc;
        pierwszy = false;
    }
    std::cout << '\n';
    std::cout << podwoj(21) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Liczby 1–6',
                        'mode' => 'output',
                        'stdin' => "6\n1 2 3 4 5 6\n",
                        'expect' => "20 40 60\n42",
                    ],
                    [
                        'name' => 'Brak parzystych',
                        'mode' => 'output',
                        'stdin' => "3\n1 3 5\n",
                        'expect' => "\n42",
                    ],
                    [
                        'name' => 'Wszystkie parzyste',
                        'mode' => 'output',
                        'stdin' => "3\n2 4 8\n",
                        'expect' => "20 40 80\n42",
                    ],
                    [
                        'name' => 'Używa konceptu',
                        'mode' => 'source',
                        'pattern' => '~template\s*<\s*std::integral\s+T\s*>~',
                        'message' => 'Ogranicz szablon przez std::integral.',
                    ],
                    [
                        'name' => 'Używa ranges',
                        'mode' => 'source',
                        'pattern' => '~std::views::filter~',
                        'message' => 'Zbuduj potok z std::views::filter.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp20-span',
            'title' => 'std::span (C++20)',
            'summary' => 'Bezpieczny widok na ciągły fragment pamięci.',
            'minutes' => 18,
            'xp' => 40,
            'standard' => 'c++20',
            'objectives' => [
                'Przyjmować std::span zamiast wskaźnika i rozmiaru',
                'Wywoływać funkcję z wektorem i fragmentem kolekcji',
                'Rozumieć, że span nie jest właścicielem danych',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::span&lt;T&gt;</code> to lekki widok na ciągły fragment pamięci: wskaźnik plus rozmiar, ale w jednym bezpiecznym typie. Funkcja przyjmująca <code>std::span&lt;const int&gt;</code> działa z wektorem, tablicą C i fragmentem <code>first(3)</code> — bez szablonów i bez utraty informacji o rozmiarze.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Suma przez span',
                    'code' => <<<'CPP'
#include <iostream>
#include <span>
#include <vector>

long long suma(std::span<const int> dane) {
    long long wynik = 0;
    for (int wartosc : dane) {
        wynik += wartosc;
    }
    return wynik;
}

int main() {
    std::vector<int> liczby{1, 2, 3, 4, 5};

    std::cout << suma(liczby) << '\n';          // 15
    std::cout << suma(liczby.first(3)) << '\n'; // 6
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::span</code> nie kopiuje danych — przekazujesz widok.',
                        '<code>span&lt;const int&gt;</code> nie pozwala modyfikować elementów.',
                        '<code>first(n)</code> i <code>last(n)</code> tworzą podwidoki bez kopiowania.',
                        'Nie zwracaj spana do danych lokalnych — dane znikną, a widok zostanie.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Span to nie właściciel',
                    'html' => 'Span nie przedłuża życia danych. Jeśli wektor zostanie zniszczony lub powiększony (realokacja), wcześniejszy span wskaże nieaktualną pamięć. Przechowuj spany tylko na czas wywołania funkcji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz sumę całej kolekcji i jej pierwszych trzech elementów.',
                'instructions' => '<p>Zdefiniuj funkcję <code>long long suma(std::span&lt;const int&gt; dane)</code>. Wczytaj <code>n</code> (n ≥ 3) i <code>n</code> liczb całkowitych. Wypisz:</p><pre class="inline-output">suma: 15
pierwsze: 6</pre><p>„pierwsze” to suma trzech pierwszych elementów — użyj <code>dane.first(3)</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n1 2 3 4 5\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <span>
#include <vector>

long long suma(std::span<const int> dane) {
    long long wynik = 0;
    // Zsumuj elementy
    return wynik;
}

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    // Wypisz sumę całości i pierwszych trzech

    return 0;
}
CPP,
                'hints' => [
                    'W funkcji iteruj po <code>dane</code> pętlą range-for.',
                    'Podwidok: <code>liczby.first(3)</code> lub <code>std::span&lt;const int&gt;(liczby).first(3)</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <span>
#include <vector>

long long suma(std::span<const int> dane) {
    long long wynik = 0;
    for (int wartosc : dane) {
        wynik += wartosc;
    }
    return wynik;
}

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    std::span<const int> widok(liczby);

    std::cout << "suma: " << suma(widok) << '\n';
    std::cout << "pierwsze: " << suma(widok.first(3)) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Pięć liczb',
                        'mode' => 'output',
                        'stdin' => "5\n1 2 3 4 5\n",
                        'expect' => "suma: 15\npierwsze: 6",
                    ],
                    [
                        'name' => 'Dokładnie trzy liczby',
                        'mode' => 'output',
                        'stdin' => "3\n10 20 30\n",
                        'expect' => "suma: 60\npierwsze: 60",
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "4\n-5 2 3 10\n",
                        'expect' => "suma: 10\npierwsze: 0",
                    ],
                    [
                        'name' => 'Używa std::span',
                        'mode' => 'source',
                        'pattern' => '~std::span\s*<\s*const\s+int\s*>~',
                        'message' => 'Funkcja suma ma przyjmować std::span<const int>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp23-format-expected',
            'title' => 'std::format i std::expected (C++23)',
            'summary' => 'Formatowanie tekstu i wyniki z możliwym błędem.',
            'minutes' => 20,
            'xp' => 45,
            'standard' => 'c++23',
            'objectives' => [
                'Formatować liczby przez std::format',
                'Zwracać wartość lub błąd przez std::expected',
                'Obsługiwać błąd bez wyjątków',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++20 dało <code>std::format</code> — bezpieczne, szybkie formatowanie w stylu Pythona. C++23 dodaje <code>std::expected&lt;T, E&gt;</code>: wynik albo wartość, albo błąd. To idealne połączenie dla funkcji, które mogą się nie udać, ale błąd jest częścią normalnego przepływu.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Formatowanie i oczekiwany wynik',
                    'code' => <<<'CPP'
#include <expected>
#include <format>
#include <iostream>
#include <string>

std::expected<double, std::string> podziel(double a, double b) {
    if (b == 0.0) {
        return std::unexpected("dzielenie przez zero");
    }
    return a / b;
}

int main() {
    auto wynik = podziel(7.0, 2.0);

    if (wynik) {
        std::cout << std::format("wynik: {:.2f}\n", *wynik);
    } else {
        std::cout << std::format("blad: {}\n", wynik.error());
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::format("{}", x)</code> wstawia wartość w miejsce nawiasów.',
                        '<code>{:.2f}</code> oznacza dwie cyfry po przecinku w formacie zmiennoprzecinkowym.',
                        '<code>std::expected</code> sprawdzasz warunkiem <code>if (wynik)</code>.',
                        'Błąd odczytasz przez <code>wynik.error()</code>, wartość przez <code>*wynik</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Wsparcie kompilatora',
                    'html' => 'Nie każdy kompilator i nie każda wersja biblioteki standardowej mają pełne C++23. MSVC 14.42 obsługuje <code>std::format</code>, <code>std::expected</code> i <code>std::print</code>. Na platformie lekcje C++23 są kompilowane z flagą najnowszego standardu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zwróć wynik lub błąd przez std::expected i sformatuj go.',
                'instructions' => '<p>Zdefiniuj funkcję <code>std::expected&lt;double, std::string&gt; podziel(double a, double b)</code>. Dla <code>b == 0</code> zwróć <code>std::unexpected("dzielenie przez zero")</code>. Wczytaj dwie liczby i wypisz przez <code>std::format</code>:</p><pre class="inline-output">wynik: 3.50</pre><p>lub:</p><pre class="inline-output">blad: dzielenie przez zero</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "7 2\n",
                'starterCode' => <<<'CPP'
#include <expected>
#include <format>
#include <iostream>
#include <string>

std::expected<double, std::string> podziel(double a, double b) {
    // Zwróć unexpected dla b == 0
    return a / b;
}

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    // Wypisz wynik lub błąd przez std::format

    return 0;
}
CPP,
                'hints' => [
                    'Błąd: <code>return std::unexpected("dzielenie przez zero");</code>.',
                    'Wypisanie: <code>std::cout &lt;&lt; std::format("wynik: {:.2f}\\n", *wynik);</code>.',
                ],
                'solution' => <<<'CPP'
#include <expected>
#include <format>
#include <iostream>
#include <string>

std::expected<double, std::string> podziel(double a, double b) {
    if (b == 0.0) {
        return std::unexpected("dzielenie przez zero");
    }
    return a / b;
}

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    auto wynik = podziel(a, b);
    if (wynik) {
        std::cout << std::format("wynik: {:.2f}\n", *wynik);
    } else {
        std::cout << std::format("blad: {}\n", wynik.error());
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '7 przez 2',
                        'mode' => 'output',
                        'stdin' => "7 2\n",
                        'expect' => 'wynik: 3.50',
                    ],
                    [
                        'name' => 'Dzielenie przez zero',
                        'mode' => 'output',
                        'stdin' => "5 0\n",
                        'expect' => 'blad: dzielenie przez zero',
                    ],
                    [
                        'name' => 'Wynik ujemny',
                        'mode' => 'output',
                        'stdin' => "-9 4\n",
                        'expect' => 'wynik: -2.25',
                    ],
                    [
                        'name' => 'Używa std::format',
                        'mode' => 'source',
                        'pattern' => '~std::format\s*\(~',
                        'message' => 'Sformatuj wynik przez std::format.',
                    ],
                    [
                        'name' => 'Używa std::expected',
                        'mode' => 'source',
                        'pattern' => '~std::expected\s*<\s*double\s*,\s*std::string\s*>~',
                        'message' => 'Funkcja ma zwracać std::expected<double, std::string>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp23-26-przeglad',
            'title' => 'C++23 i C++26 — kierunki',
            'summary' => 'std::print, nowe standardy i co przyniesie przyszłość.',
            'minutes' => 17,
            'xp' => 35,
            'standard' => 'c++23',
            'objectives' => [
                'Wypisywać dane przez std::print',
                'Rozróżniać C++23 (opublikowany) od C++26 (w toku)',
                'Wiedzieć, jak sprawdzić wsparcie funkcji w kompilatorze',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<strong>C++23</strong> (ISO/IEC 14882:2024) jest najnowszym opublikowanym standardem. Dodał m.in. <code>std::expected</code>, <code>std::print</code>, <code>std::mdspan</code>, <code>std::flat_map</code> i ulepszone ranges. <strong>C++26</strong> jest ukończony technicznie, ale publikacja ISO jeszcze trwa — kompilatory implementują go stopniowo.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'std::print (C++23)',
                    'code' => <<<'CPP'
#include <print>
#include <string>

int main() {
    std::string imie = "Ala";
    int punkty = 95;

    std::print("{}: {} pkt\n", imie, punkty);
    std::println("Witaj w CppQuest, {}!", imie);
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::print</code> formatuje i wypisuje w jednym wywołaniu.',
                        '<code>std::println</code> dodaje znak nowej linii.',
                        'C++26 kładzie nacisk na refleksję, kontrakty, bezpieczeństwo pamięci i równoległość.',
                        'Przed użyciem funkcji sprawdź tabelę wsparcia kompilatora — standard a implementacja to dwie różne rzeczy.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Jak wybrać standard?',
                    'html' => 'Nowe projekty zwykle startują z C++20 lub C++23. Starszy kod zostaje na C++11/14, dopóki toolchain i biblioteki nie zostaną zaktualizowane. Migracja powinna być świadoma — nie każda nowinka jest warta zmiany całego projektu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wypisz podsumowanie przez std::print.',
                'instructions' => '<p>Wczytaj imię (bez spacji) oraz liczbę punktów. Wypisz dwie linie, używając <code>std::print</code> i <code>std::println</code>:</p><pre class="inline-output">Ala: 95 pkt
Wynik: 95/100</pre><p>Drugą linię wypisz przez <code>std::println</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "Ala 95\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <print>
#include <string>

int main() {
    std::string imie;
    int punkty;
    // Wczytaj dane

    // Wypisz podsumowanie przez std::print i std::println

    return 0;
}
CPP,
                'hints' => [
                    'Wejście czytaj przez <code>std::cin</code> — dodaj <code>#include &lt;iostream&gt;</code>.',
                    'Pierwsza linia: <code>std::print("{}: {} pkt\\n", imie, punkty);</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <print>
#include <string>

int main() {
    std::string imie;
    int punkty;
    std::cin >> imie >> punkty;

    std::print("{}: {} pkt\n", imie, punkty);
    std::println("Wynik: {}/100", punkty);
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Ala, 95 punktów',
                        'mode' => 'output',
                        'stdin' => "Ala 95\n",
                        'expect' => "Ala: 95 pkt\nWynik: 95/100",
                    ],
                    [
                        'name' => 'Tomek, 100 punktów',
                        'mode' => 'output',
                        'stdin' => "Tomek 100\n",
                        'expect' => "Tomek: 100 pkt\nWynik: 100/100",
                    ],
                    [
                        'name' => 'Używa std::print',
                        'mode' => 'source',
                        'pattern' => '~std::print\s*\(~',
                        'message' => 'Wypisz pierwszą linię przez std::print.',
                    ],
                    [
                        'name' => 'Używa std::println',
                        'mode' => 'source',
                        'pattern' => '~std::println\s*\(~',
                        'message' => 'Wypisz drugą linię przez std::println.',
                    ],
                ],
            ],
        ],
    ],
];
