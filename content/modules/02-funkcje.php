<?php

declare(strict_types=1);

return [
    'id' => 'funkcje',
    'title' => 'Funkcje i struktury',
    'subtitle' => 'Podprogramy, referencje i własne typy',
    'description' => 'Naucz się dzielić program na funkcje, przekazywać dane przez referencję i modelować pojęcia za pomocą struktur oraz typów wyliczeniowych.',
    'outcome' => 'Napiszesz funkcje z parametrami i wartością zwracaną, użyjesz referencji do zwracania wielu wyników i zdefiniujesz własne typy danych.',
    'level' => 'Początkujący',
    'color' => '#38bdf8',
    'icon' => 'function',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'funkcje-podstawy',
            'title' => 'Funkcje i wartość zwracana',
            'summary' => 'Deklaracja, argumenty, zwracanie wyniku i przeciążanie funkcji.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Definiować funkcję z parametrami i typem zwracanym',
                'Rozumieć zasięg zmiennych lokalnych',
                'Stosować funkcje pomocnicze zamiast kopiowania kodu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Funkcja to nazwany fragment kodu, który można wywołać wielokrotnie. W C++ każda funkcja ma <strong>typ zwracany</strong>, nazwę i listę parametrów. Kompilator sprawdza, czy przekazujesz właściwe typy i czy funkcja zwraca wartość zgodną z deklaracją.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Funkcja z parametrem i wynikiem',
                    'code' => <<<'CPP'
#include <iostream>

long long silnia(int n) {
    long long wynik = 1;
    for (int i = 2; i <= n; ++i) {
        wynik *= i;
    }
    return wynik;
}

int main() {
    std::cout << silnia(5) << '\n';   // 120
    std::cout << silnia(0) << '\n';   // 1
    return 0;
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>long long</code> to 64-bitowa liczba całkowita — silnia rośnie bardzo szybko.',
                        '<code>silnia(5)</code> przekazuje argument <code>5</code> do parametru <code>n</code>. Parametr jest kopią argumentu.',
                        '<code>return wynik;</code> kończy funkcję i oddaje wartość w miejscu wywołania.',
                        'Zmienne zadeklarowane w funkcji są lokalne — <code>wynik</code> nie istnieje w <code>main</code>.',
                    ],
                ],
                [
                    'type' => 'p',
                    'html' => 'Funkcje można <strong>przeciążać</strong>: kilka funkcji o tej samej nazwie, ale różnych parametrach. Kompilator wybiera właściwą wersję na podstawie typów argumentów. To nie to samo co przeciążenie operatora — tutaj po prostu dostarczasz kilka wariantów tej samej operacji.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Deklaracja przed użyciem',
                    'html' => 'Funkcja musi być znana kompilatorowi przed wywołaniem. Jeśli definicja jest później, dodaj prototyp: <code>long long silnia(int n);</code>. W małych programach wystarczy zdefiniować funkcję przed <code>main</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz funkcję silnia i policz silnię wczytanej liczby.',
                'instructions' => '<p>Zdefiniuj funkcję <code>long long silnia(int n)</code>, która zwraca <code>n!</code> (przyjmij <code>0! = 1</code>). W <code>main</code> wczytaj liczbę całkowitą <code>n</code> (0 ≤ n ≤ 20) i wypisz:</p><pre class="inline-output">silnia: 120</pre><p>Wartość policz w funkcji, nie w <code>main</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n",
                'starterCode' => <<<'CPP'
#include <iostream>

// Zdefiniuj tutaj funkcję silnia

int main() {
    int n;
    std::cin >> n;

    // Wypisz wynik

    return 0;
}
CPP,
                'hints' => [
                    'Zacznij od <code>long long wynik = 1;</code> i mnóż w pętli od 2 do <code>n</code>.',
                    'Dla <code>n = 0</code> pętla nie wykona się ani razu — wynik pozostanie równy 1.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

long long silnia(int n) {
    long long wynik = 1;
    for (int i = 2; i <= n; ++i) {
        wynik *= i;
    }
    return wynik;
}

int main() {
    int n;
    std::cin >> n;
    std::cout << "silnia: " << silnia(n) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'n = 5',
                        'mode' => 'output',
                        'stdin' => "5\n",
                        'expect' => 'silnia: 120',
                    ],
                    [
                        'name' => 'n = 0',
                        'mode' => 'output',
                        'stdin' => "0\n",
                        'expect' => 'silnia: 1',
                    ],
                    [
                        'name' => 'n = 12',
                        'mode' => 'output',
                        'stdin' => "12\n",
                        'expect' => 'silnia: 479001600',
                    ],
                    [
                        'name' => 'Definiuje funkcję silnia',
                        'mode' => 'source',
                        'pattern' => '~long\s+long\s+silnia\s*\(\s*int\b~',
                        'message' => 'Zdefiniuj funkcję long long silnia(int n).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'referencje-parametry',
            'title' => 'Referencje w parametrach',
            'summary' => 'Przekazywanie przez wartość, przez referencję i przez const referencję.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Rozróżniać przekazywanie przez wartość i przez referencję',
                'Zwracać kilka wyników przez parametry referencyjne',
                'Stosować const referencję dla dużych obiektów',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Domyślnie argument jest <strong>kopiowany</strong> do parametru. Zmiana parametru nie wpływa na zmienną w miejscu wywołania. Referencja (<code>int&amp;</code>) to alias istniejącej zmiennej — funkcja może ją zmodyfikować. <code>const int&amp;</code> daje dostęp bez kopiowania, ale bez prawa zapisu.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Trzy sposoby przekazania',
                    'code' => <<<'CPP'
#include <iostream>
#include <string>

void przezWartosc(int x) {
    x = 100;               // zmienia tylko kopię
}

void przezReferencje(int& x) {
    x = 100;               // zmienia oryginał
}

void bezKopii(const std::string& tekst) {
    std::cout << tekst.size() << '\n';   // tylko czyta
}

int main() {
    int a = 1;
    przezWartosc(a);
    std::cout << a << '\n';   // 1

    przezReferencje(a);
    std::cout << a << '\n';   // 100

    bezKopii("CppQuest");
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Parametr <code>int&amp; x</code> musi otrzymać zmienną, nie literał: <code>przezReferencje(5)</code> się nie skompiluje.',
                        '<code>const std::string&amp;</code> unika kopiowania długiego tekstu i gwarantuje, że funkcja go nie zmieni.',
                        'Referencje są bezpieczniejsze od wskaźników: nie mogą być puste.',
                        'W C++11 referencja rvalue (<code>T&amp;&amp;</code>) obsługuje przenoszenie — omówimy ją później.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie zwracaj referencji do zmiennej lokalnej',
                    'html' => 'Zmienna lokalna znika po zakończeniu funkcji. Zwrócenie do niej referencji lub wskaźnika prowadzi do użycia zwolnionej pamięci. Zwracaj przez wartość albo przekazuj wynikowy obiekt przez referencję.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz funkcję dzielenia, która zwraca iloraz i resztę przez referencje.',
                'instructions' => '<p>Zdefiniuj funkcję:</p><pre class="inline-output">void podziel(int a, int b, int&amp; iloraz, int&amp; reszta);</pre><p>W <code>main</code> wczytaj dwie liczby całkowite (b ≠ 0), wywołaj funkcję i wypisz:</p><pre class="inline-output">iloraz: 3
reszta: 1</pre><p>Dla <code>a = 7</code>, <code>b = 2</code> wynik to iloraz 3 i reszta 1. Obsłuż też liczby ujemne zgodnie z działaniem operatorów <code>/</code> i <code>%</code> w C++.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "7 2\n",
                'starterCode' => <<<'CPP'
#include <iostream>

// Zdefiniuj funkcję podziel

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    int iloraz = 0;
    int reszta = 0;

    // Wywołaj funkcję i wypisz wynik

    return 0;
}
CPP,
                'hints' => [
                    'W funkcji przypisz <code>iloraz = a / b;</code> oraz <code>reszta = a % b;</code>.',
                    'Parametry wynikowe muszą być referencjami: <code>int&amp; iloraz, int&amp; reszta</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

void podziel(int a, int b, int& iloraz, int& reszta) {
    iloraz = a / b;
    reszta = a % b;
}

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    int iloraz = 0;
    int reszta = 0;

    podziel(a, b, iloraz, reszta);

    std::cout << "iloraz: " << iloraz << '\n';
    std::cout << "reszta: " << reszta << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '7 przez 2',
                        'mode' => 'output',
                        'stdin' => "7 2\n",
                        'expect' => "iloraz: 3\nreszta: 1",
                    ],
                    [
                        'name' => '20 przez 6',
                        'mode' => 'output',
                        'stdin' => "20 6\n",
                        'expect' => "iloraz: 3\nreszta: 2",
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "-7 2\n",
                        'expect' => "iloraz: -3\nreszta: -1",
                    ],
                    [
                        'name' => 'Używa referencji do wyników',
                        'mode' => 'source',
                        'pattern' => '~void\s+podziel\s*\([^)]*int\s*&\s*iloraz[^)]*int\s*&\s*reszta~',
                        'message' => 'Parametry iloraz i reszta muszą być referencjami (int&).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'struktury',
            'title' => 'Struktury danych',
            'summary' => 'Własne typy, listy pól i kolekcje struktur.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Definiować strukturę z kilkoma polami',
                'Tworzyć obiekty struktury i wypełniać pola',
                'Przetwarzać kolekcję struktur w pętli',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Struktura grupuje kilka wartości w jeden typ. Zamiast trzymać osobno <code>imie</code>, <code>punkty</code> i <code>klasa</code>, tworzysz <code>struct Uczen</code> z tymi polami. Kod staje się czytelniejszy, a dane jednego obiektu podróżują razem.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Struktura i kolekcja',
                    'code' => <<<'CPP'
#include <iostream>
#include <string>
#include <vector>

struct Uczen {
    std::string imie;
    int punkty;
};

int main() {
    std::vector<Uczen> klasa;
    klasa.push_back(Uczen{"Ala", 82});
    klasa.push_back(Uczen{"Tomek", 47});
    klasa.push_back(Uczen{"Marta", 91});

    int suma = 0;
    for (const auto& uczen : klasa) {
        std::cout << uczen.imie << ": " << uczen.punkty << '\n';
        suma += uczen.punkty;
    }

    double srednia = static_cast<double>(suma) / klasa.size();
    std::cout << "srednia: " << srednia << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Uczen{"Ala", 82}</code> to inicjalizacja agregatowa — wartości trafiają do pól w kolejności deklaracji.',
                        'Do pola dostajesz się kropką: <code>uczen.imie</code>.',
                        '<code>const auto&amp;</code> w pętli unika kopiowania i blokuje modyfikację.',
                        '<code>static_cast&lt;double&gt;(suma)</code> jest konieczne — inaczej dzielenie byłoby całkowite.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'struct czy class?',
                    'html' => 'W C++ <code>struct</code> i <code>class</code> różnią się domyślnym dostępem: w strukturze pola są publiczne, w klasie prywatne. Dla prostych „worków na dane” używaj <code>struct</code>; klasy z logiką i niezmiennikami zyskają na hermetyzacji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz średnią punktów i wskaż najlepszego ucznia.',
                'instructions' => '<p>Zdefiniuj strukturę <code>Uczen</code> z polami <code>std::string imie</code> i <code>int punkty</code>. Wczytaj <code>n</code>, a potem <code>n</code> wierszy w formacie <code>imie punkty</code>. Wypisz:</p><pre class="inline-output">srednia: 73.33
najlepszy: Marta</pre><p>Średnią podaj z dokładnością do dwóch miejsc po przecinku. W przypadku remisu wskaż ucznia, który pojawił się wcześniej. Załóż <code>n ≥ 1</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\nAla 82\nTomek 47\nMarta 91\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <string>
#include <vector>

// Zdefiniuj strukturę Uczen

int main() {
    int n;
    std::cin >> n;

    // Wczytaj n uczniów

    // Wypisz średnią i najlepszego

    return 0;
}
CPP,
                'hints' => [
                    'Wczytuj w pętli: <code>std::cin &gt;&gt; imie &gt;&gt; punkty;</code>, a potem dodaj <code>Uczen{imie, punkty}</code> do wektora.',
                    'Najlepszego wyznacz porównując <code>punkty &gt;</code> (nie <code>&gt;=</code>), aby przy remisie pozostał pierwszy.',
                    'Średnia: <code>static_cast&lt;double&gt;(suma) / n</code> i <code>std::fixed &lt;&lt; std::setprecision(2)</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <string>
#include <vector>

struct Uczen {
    std::string imie;
    int punkty;
};

int main() {
    int n;
    std::cin >> n;

    std::vector<Uczen> klasa;
    int suma = 0;
    Uczen najlepszy{"", -1};

    for (int i = 0; i < n; ++i) {
        std::string imie;
        int punkty;
        std::cin >> imie >> punkty;

        klasa.push_back(Uczen{imie, punkty});
        suma += punkty;

        if (punkty > najlepszy.punkty) {
            najlepszy = Uczen{imie, punkty};
        }
    }

    double srednia = static_cast<double>(suma) / n;

    std::cout << "srednia: " << std::fixed << std::setprecision(2) << srednia << '\n';
    std::cout << "najlepszy: " << najlepszy.imie << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzech uczniów',
                        'mode' => 'output',
                        'stdin' => "3\nAla 82\nTomek 47\nMarta 91\n",
                        'expect' => "srednia: 73.33\nnajlepszy: Marta",
                    ],
                    [
                        'name' => 'Remis — wygrywa pierwszy',
                        'mode' => 'output',
                        'stdin' => "3\nOla 70\nJan 70\nEwa 60\n",
                        'expect' => "srednia: 66.67\nnajlepszy: Ola",
                    ],
                    [
                        'name' => 'Jeden uczeń',
                        'mode' => 'output',
                        'stdin' => "1\nKuba 100\n",
                        'expect' => "srednia: 100.00\nnajlepszy: Kuba",
                    ],
                    [
                        'name' => 'Definiuje strukturę Uczen',
                        'mode' => 'source',
                        'pattern' => '~struct\s+Uczen\s*\{~',
                        'message' => 'Zdefiniuj strukturę Uczen.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'enum-stale',
            'title' => 'Typy wyliczeniowe i stałe',
            'summary' => 'enum class, const i constexpr w praktyce.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Definiować typ wyliczeniowy enum class',
                'Używać constexpr do stałych matematycznych',
                'Sterować logiką przez switch na wyliczeniu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>enum class</code> tworzy osobny typ o ograniczonym zbiorze wartości. W przeciwieństwie do starego <code>enum</code> wartości nie „wyciekają” do otaczającego zakresu i nie mieszają się z liczbami. To bezpieczniejsze narzędzie do opisywania stanów, rodzajów i wariantów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'enum class i constexpr',
                    'code' => <<<'CPP'
#include <iostream>

enum class Figura {
    Kolo,
    Kwadrat,
    Prostokat
};

constexpr double PI = 3.14159265358979323846;

double pole(Figura figura, double a, double b) {
    switch (figura) {
        case Figura::Kolo:
            return PI * a * a;
        case Figura::Kwadrat:
            return a * a;
        case Figura::Prostokat:
            return a * b;
    }
    return 0.0;
}

int main() {
    std::cout << pole(Figura::Kolo, 2.0, 0.0) << '\n';
    std::cout << pole(Figura::Prostokat, 3.0, 4.0) << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Wartości wyliczenia zapisujesz z kwalifikatorem: <code>Figura::Kolo</code>.',
                        '<code>constexpr</code> oznacza wartość znaną w czasie kompilacji — może być użyta w rozmiarach tablic i statycznych obliczeniach.',
                        '<code>switch</code> na <code>enum class</code> jest wyczerpujący — kompilator ostrzeże, jeśli pominiesz wariant.',
                        '<code>const</code> wystarcza dla wartości znanych dopiero w czasie działania programu.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie rzutuj wyliczeń bez potrzeby',
                    'html' => 'Wartości <code>enum class</code> nie konwertują się automatycznie na <code>int</code>. To celowe — przypadkowe porównanie wyliczenia z liczbą jest najczęściej błędem. Gdy naprawdę potrzebujesz liczby, użyj jawnego <code>static_cast&lt;int&gt;</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz pole figury na podstawie kodu typu i wymiarów.',
                'instructions' => '<p>Zdefiniuj <code>enum class Figura { Kolo, Kwadrat, Prostokat };</code> oraz stałą <code>constexpr double PI</code>. Wczytaj kod typu (<code>k</code>, <code>q</code>, <code>p</code>) oraz dwie liczby rzeczywiste <code>a</code> i <code>b</code>. Wypisz pole z dwoma miejscami po przecinku:</p><pre class="inline-output">pole: 12.57</pre><p>Dla koła użyj <code>a</code> jako promienia, dla kwadratu <code>a</code> jako boku, dla prostokąta <code>a</code> i <code>b</code>. Dla nieznanego kodu wypisz <code>blad</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "k 2 0\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>

enum class Figura {
    Kolo,
    Kwadrat,
    Prostokat
};

constexpr double PI = 3.14159265358979323846;

double pole(Figura figura, double a, double b) {
    // Uzupełnij obliczenia
    return 0.0;
}

int main() {
    char kod;
    double a;
    double b;
    std::cin >> kod >> a >> b;

    if (kod == 'k') {
        // Wypisz pole koła
    } else if (kod == 'q') {
        // Wypisz pole kwadratu
    } else if (kod == 'p') {
        // Wypisz pole prostokąta
    } else {
        std::cout << "blad\n";
    }

    return 0;
}
CPP,
                'hints' => [
                    'W <code>switch</code> zwróć <code>PI * a * a</code> dla koła, <code>a * a</code> dla kwadratu i <code>a * b</code> dla prostokąta.',
                    'Przed wypisaniem włącz <code>std::fixed &lt;&lt; std::setprecision(2)</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>

enum class Figura {
    Kolo,
    Kwadrat,
    Prostokat
};

constexpr double PI = 3.14159265358979323846;

double pole(Figura figura, double a, double b) {
    switch (figura) {
        case Figura::Kolo:
            return PI * a * a;
        case Figura::Kwadrat:
            return a * a;
        case Figura::Prostokat:
            return a * b;
    }
    return 0.0;
}

int main() {
    char kod;
    double a;
    double b;
    std::cin >> kod >> a >> b;

    std::cout << std::fixed << std::setprecision(2);

    if (kod == 'k') {
        std::cout << "pole: " << pole(Figura::Kolo, a, b) << '\n';
    } else if (kod == 'q') {
        std::cout << "pole: " << pole(Figura::Kwadrat, a, b) << '\n';
    } else if (kod == 'p') {
        std::cout << "pole: " << pole(Figura::Prostokat, a, b) << '\n';
    } else {
        std::cout << "blad\n";
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Koło o promieniu 2',
                        'mode' => 'output',
                        'stdin' => "k 2 0\n",
                        'expect' => 'pole: 12.57',
                    ],
                    [
                        'name' => 'Kwadrat o boku 3',
                        'mode' => 'output',
                        'stdin' => "q 3 0\n",
                        'expect' => 'pole: 9.00',
                    ],
                    [
                        'name' => 'Prostokąt 3 × 4',
                        'mode' => 'output',
                        'stdin' => "p 3 4\n",
                        'expect' => 'pole: 12.00',
                    ],
                    [
                        'name' => 'Nieznany kod',
                        'mode' => 'output',
                        'stdin' => "x 1 1\n",
                        'expect' => 'blad',
                    ],
                    [
                        'name' => 'Używa enum class',
                        'mode' => 'source',
                        'pattern' => '~enum\s+class\s+Figura~',
                        'message' => 'Zdefiniuj typ enum class Figura.',
                    ],
                ],
            ],
        ],
    ],
];
