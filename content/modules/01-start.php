<?php

declare(strict_types=1);

return [
    'id' => 'start',
    'title' => 'Start z C++',
    'subtitle' => 'Kompilacja, typy, wejście i pierwsza logika',
    'description' => 'Napisz pierwszy program, zrozum model kompilacji, opanuj typy i operatory, a potem podejmuj decyzje i pisz pętle.',
    'outcome' => 'Skompilujesz i uruchomisz własny program, wczytasz dane i zbudujesz prostą logikę.',
    'level' => 'Początkujący',
    'color' => '#60a5fa',
    'icon' => 'rocket',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'hello-cpp',
            'title' => 'Pierwszy program w C++',
            'summary' => 'Jak działa kompilacja, czym jest main i jak wypisać tekst na ekran.',
            'minutes' => 10,
            'xp' => 20,
            'objectives' => [
                'Zrozumieć różnicę między kodem źródłowym a programem wykonywalnym',
                'Napisać poprawną funkcję main',
                'Wypisywać tekst przez std::cout i kończyć linie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++ to język <strong>kompilowany</strong>. Plik źródłowy <code>.cpp</code> nie jest wykonywany bezpośrednio — kompilator tłumaczy go na instrukcje maszynowe i tworzy plik wykonywalny. Dzięki temu program działa szybko, a większość błędów typów wychwytuje się jeszcze przed uruchomieniem.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Minimalny program',
                    'code' => <<<'CPP'
#include <iostream>

int main() {
    std::cout << "Witaj w CppQuest!" << std::endl;
    return 0;
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>#include &lt;iostream&gt;</code> dołącza deklaracje strumieni wejścia i wyjścia.',
                        '<code>int main()</code> to punkt wejścia programu — od niej zaczyna się wykonanie.',
                        '<code>std::cout</code> to standardowy strumień wyjścia; operator <code>&lt;&lt;</code> wysyła do niego dane.',
                        '<code>std::endl</code> kończy linię i opróżnia bufor. Zwykłe <code>\n</code> też kończy linię, ale nie wymusza opróżnienia bufora.',
                        '<code>return 0;</code> oznacza poprawne zakończenie programu.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Kompilacja w praktyce',
                    'html' => 'Na platformie kod kompiluje się automatycznie po kliknięciu <strong>Kompiluj i testuj</strong>. Lokalnie wystarczy <code>g++ -std=c++11 main.cpp -o program</code>, a potem uruchomienie <code>./program</code> (Windows: <code>program.exe</code>).',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Średnik ma znaczenie',
                    'html' => 'Każda instrukcja kończy się średnikiem. Kompilator wskaże linię z błędem, ale czasem prawdziwa przyczyna jest w poprzedniej linii — np. brak średnika po deklaracji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wypisz dokładnie: Witaj w CppQuest!',
                'instructions' => '<p>Uzupełnij program tak, aby wypisał dokładnie jeden wiersz:</p><pre class="inline-output">Witaj w CppQuest!</pre><p>Użyj <code>std::cout</code> i nie dodawaj dodatkowych znaków ani pustych linii.</p>',
                'filename' => 'main.cpp',
                'starterCode' => <<<'CPP'
#include <iostream>

int main() {
    // Wypisz tutaj powitanie

    return 0;
}
CPP,
                'hints' => [
                    'Tekst umieść w cudzysłowie i przekaż do <code>std::cout</code> operatorem <code>&lt;&lt;</code>.',
                    'Zakończ linię przez <code>std::endl</code> lub <code>"\\n"</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

int main() {
    std::cout << "Witaj w CppQuest!" << std::endl;
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Wypisuje dokładnie powitanie',
                        'mode' => 'output',
                        'expect' => 'Witaj w CppQuest!',
                    ],
                    [
                        'name' => 'Używa std::cout',
                        'mode' => 'source',
                        'pattern' => '~std::cout\s*<<~',
                        'message' => 'W zadaniu chodzi o użycie std::cout.',
                    ],
                    [
                        'name' => 'Dołącza iostream',
                        'mode' => 'source',
                        'pattern' => '~#include\s*<iostream>~',
                        'message' => 'Brakuje nagłówka <iostream>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'typy-zmienne',
            'title' => 'Typy i zmienne',
            'summary' => 'Statyczne typowanie, int, double, char, bool oraz formatowanie liczb.',
            'minutes' => 13,
            'xp' => 25,
            'objectives' => [
                'Deklarować zmienne z jawnym typem',
                'Rozróżniać liczby całkowite i zmiennoprzecinkowe',
                'Formatować wynik przez std::fixed i std::setprecision',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'W C++ typ zmiennej jest znany kompilatorowi na stałe. To nie ograniczenie, lecz zabezpieczenie: nie przypiszesz przypadkiem tekstu do liczby ani nie pomylisz jednostek bez świadomej konwersji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe typy',
                    'code' => <<<'CPP'
#include <iostream>
#include <string>

int main() {
    int wiek = 25;             // liczba całkowita
    double cena = 19.99;       // liczba zmiennoprzecinkowa
    char ocena = 'A';          // pojedynczy znak
    bool aktywny = true;       // prawda / fałsz
    std::string imie = "Ala";  // tekst (biblioteka standardowa)

    std::cout << wiek << '\n';
    std::cout << cena << '\n';
    std::cout << ocena << '\n';
    std::cout << std::boolalpha << aktywny << '\n';
    std::cout << imie << '\n';
}
CPP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Liczby zmiennoprzecinkowe domyślnie wypisują się z ograniczoną precyzją. Aby uzyskać stały format, użyj <code>std::fixed</code> i <code>std::setprecision(2)</code> z nagłówka <code>&lt;iomanip&gt;</code>. Ustawienia strumienia działają do momentu zmiany — nie musisz powtarzać ich przy każdym wypisaniu.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Dzielenie liczb całkowitych',
                    'html' => '<code>5 / 2</code> dla typów całkowitych daje <code>2</code>, a nie <code>2.5</code>. Jeśli chcesz część ułamkową, przynajmniej jeden operand musi być typu <code>double</code>: <code>5.0 / 2</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wczytaj liczbę całkowitą i rzeczywistą, a następnie wypisz je oraz ich sumę.',
                'instructions' => '<p>Program wczytuje dwie wartości: <code>int a</code> oraz <code>double b</code>. Wypisz dokładnie trzy linie:</p><pre class="inline-output">a = 3
b = 4.50
suma = 7.50</pre><p>Liczby <code>b</code> i <code>suma</code> mają mieć zawsze dwa miejsca po przecinku. Nie wypisuj żadnych opisów poza podanymi.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3 4.5\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>

int main() {
    int a;
    double b;
    std::cin >> a >> b;

    std::cout << "a = " << a << '\n';
    // Wypisz b i sumę z dwoma miejscami po przecinku

    return 0;
}
CPP,
                'hints' => [
                    'Włącz format stały: <code>std::cout &lt;&lt; std::fixed &lt;&lt; std::setprecision(2);</code>.',
                    'Sumę policz jako <code>a + b</code> — konwersja <code>int</code> na <code>double</code> wykona się automatycznie.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>

int main() {
    int a;
    double b;
    std::cin >> a >> b;

    std::cout << "a = " << a << '\n';
    std::cout << std::fixed << std::setprecision(2);
    std::cout << "b = " << b << '\n';
    std::cout << "suma = " << (a + b) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Dane 3 i 4.5',
                        'mode' => 'output',
                        'stdin' => "3 4.5\n",
                        'expect' => "a = 3\nb = 4.50\nsuma = 7.50",
                    ],
                    [
                        'name' => 'Dane 10 i 0.25',
                        'mode' => 'output',
                        'stdin' => "10 0.25\n",
                        'expect' => "a = 10\nb = 0.25\nsuma = 10.25",
                    ],
                    [
                        'name' => 'Dane ujemne',
                        'mode' => 'output',
                        'stdin' => "-2 1.5\n",
                        'expect' => "a = -2\nb = 1.50\nsuma = -0.50",
                    ],
                    [
                        'name' => 'Używa typu double',
                        'mode' => 'source',
                        'pattern' => '~\bdouble\b~',
                        'message' => 'Zadeklaruj zmienną typu double.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'operatory-wejscie',
            'title' => 'Operatory i wejście',
            'summary' => 'Arytmetyka, dzielenie całkowite, modulo i wczytywanie danych.',
            'minutes' => 12,
            'xp' => 25,
            'objectives' => [
                'Wczytywać wiele wartości przez std::cin',
                'Rozumieć dzielenie całkowite i operator reszty',
                'Wypisywać wyniki w przewidywalnym formacie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Operator <code>&gt;&gt;</code> wczytuje dane ze standardowego wejścia i pomija początkowe białe znaki. Możesz połączyć kilka odczytów w łańcuch: <code>std::cin &gt;&gt; a &gt;&gt; b;</code>. Wartości są konwertowane do typów zmiennych, więc dla <code>int</code> część ułamkowa wejścia zostałaby zatrzymana na kropce.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe operatory',
                    'code' => <<<'CPP'
#include <iostream>

int main() {
    int a = 7;
    int b = 2;

    std::cout << a + b << '\n';  // 9
    std::cout << a - b << '\n';  // 5
    std::cout << a * b << '\n';  // 14
    std::cout << a / b << '\n';  // 3 — dzielenie całkowite
    std::cout << a % b << '\n';  // 1 — reszta z dzielenia
}
CPP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Operatory porównania (<code>==</code>, <code>!=</code>, <code>&lt;</code>, <code>&gt;</code>) zwracają <code>bool</code>. Nie myl <code>=</code> (przypisanie) z <code>==</code> (porównanie) — to klasyczne źródło błędów logicznych, którego kompilator nie zawsze wychwyci.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Kolejność działań',
                    'html' => 'Mnożenie i dzielenie mają wyższy priorytet niż dodawanie i odejmowanie. Nawiasy są darmowe i zwiększają czytelność: <code>(a + b) * 2</code> nie pozostawia wątpliwości.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Dla dwóch liczb całkowitych wypisz wszystkie podstawowe działania.',
                'instructions' => '<p>Wczytaj dwie liczby całkowite <code>a</code> i <code>b</code>. Wypisz pięć linii:</p><pre class="inline-output">suma: 9
roznica: 5
iloczyn: 14
iloraz: 3
reszta: 1</pre><p>Przykład powyżej dotyczy <code>a = 7</code>, <code>b = 2</code>. Używaj dzielenia całkowitego i operatora <code>%</code>. Załóż, że <code>b</code> nie jest zerem.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "7 2\n",
                'starterCode' => <<<'CPP'
#include <iostream>

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "suma: " << (a + b) << '\n';
    // Uzupełnij pozostałe działania

    return 0;
}
CPP,
                'hints' => [
                    'Różnica to <code>a - b</code>, iloczyn <code>a * b</code>.',
                    'Iloraz całkowity to <code>a / b</code>, a resztę zwraca <code>a % b</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "suma: " << (a + b) << '\n';
    std::cout << "roznica: " << (a - b) << '\n';
    std::cout << "iloczyn: " << (a * b) << '\n';
    std::cout << "iloraz: " << (a / b) << '\n';
    std::cout << "reszta: " << (a % b) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Dane 7 i 2',
                        'mode' => 'output',
                        'stdin' => "7 2\n",
                        'expect' => "suma: 9\nroznica: 5\niloczyn: 14\niloraz: 3\nreszta: 1",
                    ],
                    [
                        'name' => 'Dane 20 i 6',
                        'mode' => 'output',
                        'stdin' => "20 6\n",
                        'expect' => "suma: 26\nroznica: 14\niloczyn: 120\niloraz: 3\nreszta: 2",
                    ],
                    [
                        'name' => 'Używa operatora %',
                        'mode' => 'source',
                        'pattern' => '~%\s*b~',
                        'message' => 'Resztę z dzielenia policz operatorem %.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'decyzje-switch',
            'title' => 'Decyzje i switch',
            'summary' => 'if, else if, switch oraz walidacja danych wejściowych.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Budować warunki z if i else',
                'Używać switch do wielu wariantów',
                'Odrzucać niepoprawne dane wejściowe',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Instrukcja <code>if</code> wykonuje blok, gdy warunek jest prawdziwy. Łańcuch <code>else if</code> sprawdza kolejne przypadki, a <code>else</code> obsługuje wszystko pozostałe. Pamiętaj, że warunek w C++ nie musi być typu <code>bool</code> — zero oznacza fałsz, każda inna wartość prawdę.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Klasyfikacja oceny',
                    'code' => <<<'CPP'
#include <iostream>

int main() {
    int punkty;
    std::cin >> punkty;

    if (punkty < 0 || punkty > 100) {
        std::cout << "Blad\n";
    } else {
        switch (punkty / 10) {
            case 10:
            case 9:
                std::cout << "A\n";
                break;
            case 8:
                std::cout << "B\n";
                break;
            case 7:
                std::cout << "C\n";
                break;
            case 6:
                std::cout << "D\n";
                break;
            default:
                std::cout << "F\n";
                break;
        }
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>switch</code> porównuje wartość całkowitą z etykietami <code>case</code>.',
                        'Bez <code>break</code> wykonanie „przeskakuje” do kolejnego przypadku — czasem to celowe, ale zwykle jest błędem.',
                        '<code>default</code> obsługuje wartości spoza listy przypadków.',
                        'Warunki łączymy operatorami <code>&amp;&amp;</code> (i), <code>||</code> (lub) oraz <code>!</code> (nie).',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Zakresy w switch',
                    'html' => '<code>switch</code> nie przyjmuje zakresów typu <code>case 80..89</code>. Dlatego dzielimy punkty przez 10 — w ten sposób zakresy zamieniamy na pojedyncze wartości. Dla bardziej złożonych warunków wygodniejsze są <code>if</code> / <code>else if</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zamień punkty 0–100 na ocenę literową A–F.',
                'instructions' => '<p>Wczytaj liczbę całkowitą <code>punkty</code>. Wypisz <code>Ocena: X</code>, gdzie X to:</p><ul><li><strong>A</strong> dla 90–100,</li><li><strong>B</strong> dla 80–89,</li><li><strong>C</strong> dla 70–79,</li><li><strong>D</strong> dla 60–69,</li><li><strong>F</strong> dla 0–59.</li></ul><p>Dla wartości spoza zakresu 0–100 wypisz <code>Blad</code>. Użyj <code>switch</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "95\n",
                'starterCode' => <<<'CPP'
#include <iostream>

int main() {
    int punkty;
    std::cin >> punkty;

    // Sprawdź zakres i wypisz ocenę

    return 0;
}
CPP,
                'hints' => [
                    'Najpierw odrzuć wartości ujemne i większe od 100.',
                    'W <code>switch (punkty / 10)</code> połącz <code>case 10:</code> i <code>case 9:</code>.',
                    'Nie zapomnij o <code>break</code> po każdym wariancie.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

int main() {
    int punkty;
    std::cin >> punkty;

    if (punkty < 0 || punkty > 100) {
        std::cout << "Blad\n";
        return 0;
    }

    switch (punkty / 10) {
        case 10:
        case 9:
            std::cout << "Ocena: A\n";
            break;
        case 8:
            std::cout << "Ocena: B\n";
            break;
        case 7:
            std::cout << "Ocena: C\n";
            break;
        case 6:
            std::cout << "Ocena: D\n";
            break;
        default:
            std::cout << "Ocena: F\n";
            break;
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '95 punktów to A',
                        'mode' => 'output',
                        'stdin' => "95\n",
                        'expect' => 'Ocena: A',
                    ],
                    [
                        'name' => '84 punkty to B',
                        'mode' => 'output',
                        'stdin' => "84\n",
                        'expect' => 'Ocena: B',
                    ],
                    [
                        'name' => '71 punktów to C',
                        'mode' => 'output',
                        'stdin' => "71\n",
                        'expect' => 'Ocena: C',
                    ],
                    [
                        'name' => '60 punktów to D',
                        'mode' => 'output',
                        'stdin' => "60\n",
                        'expect' => 'Ocena: D',
                    ],
                    [
                        'name' => '42 punkty to F',
                        'mode' => 'output',
                        'stdin' => "42\n",
                        'expect' => 'Ocena: F',
                    ],
                    [
                        'name' => 'Wartość poza zakresem',
                        'mode' => 'output',
                        'stdin' => "101\n",
                        'expect' => 'Blad',
                    ],
                    [
                        'name' => 'Używa switch',
                        'mode' => 'source',
                        'pattern' => '~\bswitch\s*\(~',
                        'message' => 'W zadaniu wymagana jest instrukcja switch.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'petle',
            'title' => 'Pętle i akumulatory',
            'summary' => 'for, while, zakresy i sumowanie danych w pętli.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Pisać pętle for z licznikiem',
                'Akumulować wynik w zmiennej',
                'Łączyć pętlę z warunkiem wewnątrz',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Pętla <code>for</code> ma trzy części: inicjalizację, warunek kontynuacji i krok. Wszystkie są opcjonalne, ale w klasycznym liczeniu od 1 do <code>n</code> wyglądają znajomo. Pętla <code>while</code> sprawdza warunek przed każdym obiegiem, a <code>do...while</code> — po nim.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Suma i licznik parzystych',
                    'code' => <<<'CPP'
#include <iostream>

int main() {
    int n = 5;
    int suma = 0;
    int parzyste = 0;

    for (int i = 1; i <= n; ++i) {
        suma += i;
        if (i % 2 == 0) {
            ++parzyste;
        }
    }

    std::cout << "suma: " << suma << '\n';
    std::cout << "parzyste: " << parzyste << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>++i</code> zwiększa licznik o 1; w pętli for kolejność <code>++i</code> / <code>i++</code> nie ma znaczenia dla wyniku.',
                        '<code>suma += i</code> to skrót od <code>suma = suma + i</code>.',
                        '<code>i % 2 == 0</code> sprawdza parzystość.',
                        'Zmienna zadeklarowana w nagłówku pętli istnieje tylko wewnątrz niej.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Zacznij od zera',
                    'html' => 'Akumulator (suma) inicjalizuj jawnie: <code>int suma = 0;</code>. Niezainicjalizowana zmienna lokalna zawiera nieokreśloną wartość — to błąd, którego kompilator może nie wykryć.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz sumę liczb od 1 do n oraz liczbę parzystych w tym zakresie.',
                'instructions' => '<p>Wczytaj liczbę całkowitą <code>n</code> (0 ≤ n ≤ 1000). Wypisz dwie linie:</p><pre class="inline-output">suma: 15
parzyste: 2</pre><p>Przykład dotyczy <code>n = 5</code>. Liczby parzyste w zakresie 1..n to 2 i 4, więc wynik to 2. Dla <code>n = 0</code> wypisz <code>suma: 0</code> i <code>parzyste: 0</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n",
                'starterCode' => <<<'CPP'
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    int suma = 0;
    int parzyste = 0;

    // Napisz pętlę od 1 do n

    std::cout << "suma: " << suma << '\n';
    std::cout << "parzyste: " << parzyste << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Warunek pętli to <code>i &lt;= n</code>, a krok <code>++i</code>.',
                    'Do sumy dodawaj każdą wartość, a licznik parzystych zwiększaj tylko dla <code>i % 2 == 0</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    int suma = 0;
    int parzyste = 0;

    for (int i = 1; i <= n; ++i) {
        suma += i;
        if (i % 2 == 0) {
            ++parzyste;
        }
    }

    std::cout << "suma: " << suma << '\n';
    std::cout << "parzyste: " << parzyste << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'n = 5',
                        'mode' => 'output',
                        'stdin' => "5\n",
                        'expect' => "suma: 15\nparzyste: 2",
                    ],
                    [
                        'name' => 'n = 1',
                        'mode' => 'output',
                        'stdin' => "1\n",
                        'expect' => "suma: 1\nparzyste: 0",
                    ],
                    [
                        'name' => 'n = 0',
                        'mode' => 'output',
                        'stdin' => "0\n",
                        'expect' => "suma: 0\nparzyste: 0",
                    ],
                    [
                        'name' => 'n = 10',
                        'mode' => 'output',
                        'stdin' => "10\n",
                        'expect' => "suma: 55\nparzyste: 5",
                    ],
                    [
                        'name' => 'Używa pętli for',
                        'mode' => 'source',
                        'pattern' => '~\bfor\s*\(~',
                        'message' => 'W zadaniu wymagana jest pętla for.',
                    ],
                ],
            ],
        ],
    ],
];
