<?php

declare(strict_types=1);

return [
    'id' => 'szablony',
    'title' => 'Szablony',
    'subtitle' => 'Kod generyczny bez powtarzania',
    'description' => 'Pisz funkcje i klasy działające z wieloma typami: od prostych szablonów funkcji po specjalizacje i pakiety parametrów.',
    'outcome' => 'Będziesz tworzyć generyczne funkcje i kontenery oraz rozumieć, jak kompilator dobiera typy.',
    'level' => 'Zaawansowany',
    'color' => '#facc15',
    'icon' => 'code',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'szablony-funkcji',
            'title' => 'Szablony funkcji',
            'summary' => 'template, dedukcja typów i ponowne użycie algorytmu.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Definiować funkcję szablonową z parametrem typu',
                'Pozwolić kompilatorowi wydedukować typ argumentu',
                'Unikać powielania tej samej logiki dla różnych typów',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Szablon funkcji to przepis na funkcję. Zamiast pisać osobno <code>maxInt</code> i <code>maxDouble</code>, definiujesz <code>template&lt;typename T&gt; T maks(T a, T b)</code>. Kompilator tworzy konkretną wersję dla każdego użytego typu — bez narzutu w czasie działania.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Funkcja szablonowa',
                    'code' => <<<'CPP'
#include <iostream>

template <typename T>
T maks(T a, T b) {
    return a > b ? a : b;
}

int main() {
    std::cout << maks(3, 8) << '\n';        // T = int
    std::cout << maks(2.5, 1.5) << '\n';    // T = double
    std::cout << maks('a', 'z') << '\n';    // T = char
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>typename T</code> (lub <code>class T</code>) to parametr typu, nie konkretny typ.',
                        'Oba argumenty muszą mieć ten sam typ — <code>maks(3, 2.5)</code> wymaga jawnego <code>maks&lt;double&gt;(3, 2.5)</code>.',
                        'Kod szablonu musi być widoczny w miejscu użycia — dlatego definicje trafiają do nagłówków.',
                        'Szablon nie istnieje jako funkcja, dopóki nie zostanie użyty z konkretnym typem.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Szablon to nie makro',
                    'html' => 'Szablony są sprawdzane przez kompilator pod względem typów. Makro tylko podmienia tekst i potrafi wywołać błąd w najmniej oczekiwanym miejscu. Zawsze preferuj szablony lub funkcje <code>constexpr</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz szablon maksimum dla int i double.',
                'instructions' => '<p>Zdefiniuj szablon:</p><pre class="inline-output">template &lt;typename T&gt;
T maks(T a, T b);</pre><p>Wczytaj dwie liczby całkowite oraz dwie liczby rzeczywiste. Wypisz:</p><pre class="inline-output">max int: 7
max double: 3.50</pre><p>Wartość <code>double</code> podaj z dwoma miejscami po przecinku.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3 7 2.5 3.5\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>

// Zdefiniuj szablon maks

int main() {
    int a;
    int b;
    double x;
    double y;
    std::cin >> a >> b >> x >> y;

    // Wypisz maksima

    return 0;
}
CPP,
                'hints' => [
                    'Szablon zaczyna się od <code>template &lt;typename T&gt;</code>.',
                    'Wywołaj <code>maks(a, b)</code> oraz <code>maks(x, y)</code> — typ wydedukuje się sam.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>

template <typename T>
T maks(T a, T b) {
    return a > b ? a : b;
}

int main() {
    int a;
    int b;
    double x;
    double y;
    std::cin >> a >> b >> x >> y;

    std::cout << "max int: " << maks(a, b) << '\n';
    std::cout << "max double: " << std::fixed << std::setprecision(2) << maks(x, y) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Int 7, double 3.5',
                        'mode' => 'output',
                        'stdin' => "3 7 2.5 3.5\n",
                        'expect' => "max int: 7\nmax double: 3.50",
                    ],
                    [
                        'name' => 'Ujemne wartości',
                        'mode' => 'output',
                        'stdin' => "-5 -2 -9.5 -3.5\n",
                        'expect' => "max int: -2\nmax double: -3.50",
                    ],
                    [
                        'name' => 'Definiuje szablon',
                        'mode' => 'source',
                        'pattern' => '~template\s*<\s*typename\s+T\s*>\s*T\s+maks~',
                        'message' => 'Zdefiniuj szablon template <typename T> T maks(T, T).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'szablony-klas',
            'title' => 'Szablony klas',
            'summary' => 'Generyczny stos, metody składowe i niezależność od typu.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Definiować klasę szablonową z parametrem typu',
                'Używać klasy z różnymi typami',
                'Zapewniać poprawny stan przy operacjach push i pop',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Szablon klasy działa jak przepis na całą strukturę danych. <code>Stos&lt;int&gt;</code> i <code>Stos&lt;std::string&gt;</code> to dwie niezależne klasy wygenerowane z tego samego kodu. W C++11 metody można definiować wewnątrz szablonu, bez rozdzielania na pliki.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Generyczny stos',
                    'code' => <<<'CPP'
#include <iostream>
#include <stdexcept>
#include <vector>

template <typename T>
class Stos {
public:
    void push(const T& wartosc) {
        dane_.push_back(wartosc);
    }

    T pop() {
        if (dane_.empty()) {
            throw std::runtime_error("Stos jest pusty");
        }
        T wartosc = dane_.back();
        dane_.pop_back();
        return wartosc;
    }

    bool empty() const { return dane_.empty(); }
    std::size_t size() const { return dane_.size(); }

private:
    std::vector<T> dane_;
};

int main() {
    Stos<int> liczby;
    liczby.push(1);
    liczby.push(2);
    liczby.push(3);

    while (!liczby.empty()) {
        std::cout << liczby.pop() << ' ';
    }
    std::cout << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Stos&lt;int&gt;</code> to pełna nazwa typu — parametr jest częścią typu.',
                        '<code>std::size_t</code> to standardowy typ rozmiarów; zwracaj go z <code>size()</code>.',
                        'Metody szablonu są generowane dopiero przy użyciu — błąd w nieużywanej metodzie może pozostać ukryty.',
                        'Rzucanie <code>std::runtime_error</code> przy pustym stosie jasno sygnalizuje błąd logiki.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie rozdzielaj definicji do .cpp',
                    'html' => 'Kompilator musi widzieć całe ciało szablonu w miejscu użycia. Jeśli przeniesiesz metody do pliku <code>.cpp</code>, linker nie znajdzie konkretnej instancji. Trzymaj szablony w nagłówkach (<code>.hpp</code>).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj szablon stosu i wypisz elementy w odwrotnej kolejności.',
                'instructions' => '<p>Zdefiniuj szablon klasy <code>Stos&lt;T&gt;</code> z metodami <code>push</code>, <code>pop</code>, <code>empty</code> i <code>size</code>. Wczytaj <code>n</code> i <code>n</code> liczb całkowitych, wkładaj je na stos, a następnie zdejmuj i wypisuj:</p><pre class="inline-output">pop: 3
pop: 2
pop: 1
rozmiar: 0</pre><p>Po zdjęciu wszystkich elementów wypisz rozmiar stosu.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n1 2 3\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <vector>

// Uzupełnij szablon klasy Stos

template <typename T>
class Stos {
public:
    void push(const T& wartosc) {
        // Dodaj element
    }

    T pop() {
        // Zwróć i usuń ostatni element
        return T();
    }

    bool empty() const { return true; }
    std::size_t size() const { return 0; }

private:
    std::vector<T> dane_;
};

int main() {
    int n;
    std::cin >> n;

    Stos<int> stos;
    for (int i = 0; i < n; ++i) {
        int wartosc;
        std::cin >> wartosc;
        stos.push(wartosc);
    }

    // Zdejmij i wypisz elementy

    return 0;
}
CPP,
                'hints' => [
                    'Wewnątrz klasy użyj <code>std::vector&lt;T&gt; dane_;</code>.',
                    '<code>pop()</code> pobiera <code>dane_.back()</code>, usuwa przez <code>pop_back()</code> i zwraca wartość.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <vector>

template <typename T>
class Stos {
public:
    void push(const T& wartosc) {
        dane_.push_back(wartosc);
    }

    T pop() {
        T wartosc = dane_.back();
        dane_.pop_back();
        return wartosc;
    }

    bool empty() const { return dane_.empty(); }
    std::size_t size() const { return dane_.size(); }

private:
    std::vector<T> dane_;
};

int main() {
    int n;
    std::cin >> n;

    Stos<int> stos;
    for (int i = 0; i < n; ++i) {
        int wartosc;
        std::cin >> wartosc;
        stos.push(wartosc);
    }

    while (!stos.empty()) {
        std::cout << "pop: " << stos.pop() << '\n';
    }
    std::cout << "rozmiar: " << stos.size() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy elementy',
                        'mode' => 'output',
                        'stdin' => "3\n1 2 3\n",
                        'expect' => "pop: 3\npop: 2\npop: 1\nrozmiar: 0",
                    ],
                    [
                        'name' => 'Jeden element',
                        'mode' => 'output',
                        'stdin' => "1\n42\n",
                        'expect' => "pop: 42\nrozmiar: 0",
                    ],
                    [
                        'name' => 'Cztery elementy',
                        'mode' => 'output',
                        'stdin' => "4\n5 6 7 8\n",
                        'expect' => "pop: 8\npop: 7\npop: 6\npop: 5\nrozmiar: 0",
                    ],
                    [
                        'name' => 'Definiuje szablon klasy',
                        'mode' => 'source',
                        'pattern' => '~template\s*<\s*typename\s+T\s*>\s*class\s+Stos~',
                        'message' => 'Zdefiniuj szablon template <typename T> class Stos.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'specjalizacja',
            'title' => 'Specjalizacja szablonów',
            'summary' => 'Wersje specjalne dla wybranych typów.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Definiować pełną specjalizację szablonu funkcji',
                'Zapewniać sensowne zachowanie domyślne',
                'Rozumieć, kiedy specjalizacja jest lepsza od if-ów na typie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Czasem ogólny algorytm nie pasuje do konkretnego typu. <strong>Specjalizacja</strong> pozwala dostarczyć osobną implementację dla wybranego typu, zachowując wersję ogólną dla pozostałych. Składnia <code>template &lt;&gt;</code> oznacza pełną specjalizację — wszystkie parametry są ustalone.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Nazwa typu i specjalizacje',
                    'code' => <<<'CPP'
#include <iostream>
#include <string>

template <typename T>
std::string nazwaTypu() {
    return "inny";
}

template <>
std::string nazwaTypu<int>() {
    return "int";
}

template <>
std::string nazwaTypu<double>() {
    return "double";
}

int main() {
    std::cout << nazwaTypu<int>() << '\n';      // int
    std::cout << nazwaTypu<double>() << '\n';   // double
    std::cout << nazwaTypu<char>() << '\n';     // inny
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>template &lt;&gt;</code> poprzedza pełną specjalizację.',
                        'Wersja ogólna musi istnieć przed specjalizacjami.',
                        'Specjalizacja musi być widoczna przed pierwszym użyciem — inaczej kompilator wybierze wersję ogólną.',
                        'Specjalizacje działają też dla szablonów klas, np. <code>std::hash&lt;MojaKlasa&gt;</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Specjalizacja a przeciążenie',
                    'html' => 'Dla funkcji często lepsze jest zwykłe przeciążenie — jest prostsze i bierze udział w normalnym wyborze funkcji. Specjalizacja funkcji bywa zaskakująca, bo nie zawsze wygrywa z przeciążeniem. Używaj jej świadomie.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zwróć nazwę typu dla int, double i pozostałych.',
                'instructions' => '<p>Zdefiniuj szablon <code>nazwaTypu&lt;T&gt;()</code>, który domyślnie zwraca <code>inny</code>, oraz pełne specjalizacje dla <code>int</code> (<code>int</code>) i <code>double</code> (<code>double</code>). Wczytaj znak: <code>i</code>, <code>d</code> lub <code>c</code> i wypisz:</p><pre class="inline-output">typ: int</pre><p>Dla <code>i</code> użyj <code>nazwaTypu&lt;int&gt;()</code>, dla <code>d</code> — <code>nazwaTypu&lt;double&gt;()</code>, dla pozostałych — <code>nazwaTypu&lt;char&gt;()</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "i\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <string>

// Zdefiniuj szablon nazwaTypu i specjalizacje

int main() {
    char kod;
    std::cin >> kod;

    std::string wynik;
    if (kod == 'i') {
        // wynik = nazwaTypu<int>();
    } else if (kod == 'd') {
        // wynik = nazwaTypu<double>();
    } else {
        // wynik = nazwaTypu<char>();
    }

    std::cout << "typ: " << wynik << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Wersja ogólna: <code>template &lt;typename T&gt; std::string nazwaTypu() { return "inny"; }</code>.',
                    'Specjalizacja: <code>template &lt;&gt; std::string nazwaTypu&lt;int&gt;() { return "int"; }</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <string>

template <typename T>
std::string nazwaTypu() {
    return "inny";
}

template <>
std::string nazwaTypu<int>() {
    return "int";
}

template <>
std::string nazwaTypu<double>() {
    return "double";
}

int main() {
    char kod;
    std::cin >> kod;

    std::string wynik;
    if (kod == 'i') {
        wynik = nazwaTypu<int>();
    } else if (kod == 'd') {
        wynik = nazwaTypu<double>();
    } else {
        wynik = nazwaTypu<char>();
    }

    std::cout << "typ: " << wynik << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Typ int',
                        'mode' => 'output',
                        'stdin' => "i\n",
                        'expect' => 'typ: int',
                    ],
                    [
                        'name' => 'Typ double',
                        'mode' => 'output',
                        'stdin' => "d\n",
                        'expect' => 'typ: double',
                    ],
                    [
                        'name' => 'Inny typ',
                        'mode' => 'output',
                        'stdin' => "c\n",
                        'expect' => 'typ: inny',
                    ],
                    [
                        'name' => 'Definiuje specjalizację',
                        'mode' => 'source',
                        'pattern' => '~template\s*<>\s*std::string\s+nazwaTypu\s*<\s*int\s*>~',
                        'message' => 'Dodaj pełną specjalizację template <> dla int.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'variadic-templates',
            'title' => 'Pakiety parametrów',
            'summary' => 'Variadic templates i sumowanie dowolnej liczby argumentów.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Definiować szablon z pakietem parametrów',
                'Rozwijać pakiet w inicjalizacji tablicy',
                'Docenić elastyczność generycznego kodu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++11 wprowadził <strong>variadic templates</strong>: funkcja może przyjąć dowolną liczbę argumentów różnych typów. Zapis <code>typename... Args</code> to pakiet parametrów, a <code>args...</code> rozwija go w miejscu użycia. W prostych przypadkach wystarczy rozwinąć pakiet do tablicy i zsumować elementy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Suma dowolnej liczby argumentów',
                    'code' => <<<'CPP'
#include <iostream>

template <typename... Args>
int suma(Args... args) {
    int wynik = 0;
    int wartosci[] = { args... };
    for (int wartosc : wartosci) {
        wynik += wartosc;
    }
    return wynik;
}

int main() {
    std::cout << suma(1, 2, 3) << '\n';        // 6
    std::cout << suma(10, 20, 30, 40) << '\n'; // 100
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Args...</code> to pakiet typów; <code>args...</code> to pakiet wartości.',
                        '<code>{ args... }</code> rozwija pakiet do listy inicjalizacyjnej tablicy.',
                        'Taka implementacja wymaga co najmniej jednego argumentu — pusta tablica nie ma sensu.',
                        'Bardziej ogólne rozwiązania używają rekurencji lub wyrażeń fold z C++17.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Skąd nazwa variadic?',
                    'html' => 'Od łacińskiego <em>variadic</em> — „o zmiennej liczbie”. W C istniały funkcje <code>printf</code> z <code>...</code>, ale bez kontroli typów. Variadic templates są w pełni typowane: kompilator zna typ każdego argumentu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz szablon sumujący dowolną liczbę argumentów.',
                'instructions' => '<p>Zdefiniuj:</p><pre class="inline-output">template &lt;typename... Args&gt;
int suma(Args... args);</pre><p>Wczytaj cztery liczby całkowite i wypisz ich sumę, wywołując <code>suma(a, b, c, d)</code>:</p><pre class="inline-output">suma: 26</pre><p>Dla <code>3 7 2 14</code> wynik to 26. Nie używaj pętli w <code>main</code> do sumowania — całą pracę wykonuje szablon.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3 7 2 14\n",
                'starterCode' => <<<'CPP'
#include <iostream>

// Zdefiniuj szablon suma

int main() {
    int a;
    int b;
    int c;
    int d;
    std::cin >> a >> b >> c >> d;

    // Wypisz sumę

    return 0;
}
CPP,
                'hints' => [
                    'Rozwiń pakiet do tablicy: <code>int wartosci[] = { args... };</code>.',
                    'Zsumuj elementy pętlą range-for wewnątrz szablonu.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

template <typename... Args>
int suma(Args... args) {
    int wynik = 0;
    int wartosci[] = { args... };
    for (int wartosc : wartosci) {
        wynik += wartosc;
    }
    return wynik;
}

int main() {
    int a;
    int b;
    int c;
    int d;
    std::cin >> a >> b >> c >> d;

    std::cout << "suma: " << suma(a, b, c, d) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Cztery liczby',
                        'mode' => 'output',
                        'stdin' => "3 7 2 14\n",
                        'expect' => 'suma: 26',
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "-5 10 0 -2\n",
                        'expect' => 'suma: 3',
                    ],
                    [
                        'name' => 'Definiuje pakiet parametrów',
                        'mode' => 'source',
                        'pattern' => '~template\s*<\s*typename\s*\.\.\.\s*Args\s*>~',
                        'message' => 'Użyj pakietu parametrów: template <typename... Args>.',
                    ],
                ],
            ],
        ],
    ],
];
