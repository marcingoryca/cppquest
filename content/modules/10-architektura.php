<?php

declare(strict_types=1);

return [
    'id' => 'architektura',
    'title' => 'Architektura i praktyka',
    'subtitle' => 'Interfejsy, namespace i wzorce',
    'description' => 'Oddzielaj odpowiedzialności, nazywaj przestrzenie, wstrzykuj zależności i rozwiązuj problemy wzorcami z biblioteki standardowej.',
    'outcome' => 'Zaprojektujesz mały system w warstwach, z testowalnymi interfejsami i czytelną organizacją kodu.',
    'level' => 'Zaawansowany',
    'color' => '#818cf8',
    'icon' => 'layers',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'solid-interfejsy',
            'title' => 'Interfejsy i wstrzykiwanie zależności',
            'summary' => 'Programuj do interfejsu, nie do konkretnej implementacji.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Oddzielić logikę biznesową od szczegółów wejścia/wyjścia',
                'Wstrzyknąć zależność przez referencję do interfejsu',
                'Podmienić implementację bez zmiany serwisu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Zasada odwrócenia zależności mówi: moduł wysokiego poziomu nie powinien znać szczegółów niskiego poziomu. Serwis logiki nie powinien wiedzieć, czy log trafia na konsolę, do pliku, czy nigdzie. Wystarczy mu interfejs <code>Logger</code>, a konkretną implementację dostaje z zewnątrz.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Serwis zależny od interfejsu',
                    'code' => <<<'CPP'
#include <iostream>
#include <string>

class Logger {
public:
    virtual ~Logger() {}
    virtual void log(const std::string& tekst) = 0;
};

class ConsoleLogger : public Logger {
public:
    void log(const std::string& tekst) override {
        std::cout << "[LOG] " << tekst << '\n';
    }
};

class NullLogger : public Logger {
public:
    void log(const std::string&) override {}
};

class Serwis {
public:
    explicit Serwis(Logger& logger) : logger_(logger) {}

    void wykonaj(int n) {
        logger_.log("start");
        for (int i = 1; i <= n; ++i) {
            logger_.log("krok " + std::to_string(i));
        }
        logger_.log("koniec");
    }

private:
    Logger& logger_;
};

int main() {
    ConsoleLogger konsola;
    Serwis serwis(konsola);
    serwis.wykonaj(2);
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Serwis</code> zależy od abstrakcji <code>Logger</code>, a nie od <code>ConsoleLogger</code>.',
                        'Zależność jest przekazywana w konstruktorze — to wstrzykiwanie zależności.',
                        '<code>NullLogger</code> przydaje się w testach: pozwala wyłączyć logowanie bez zmian w serwisie.',
                        'W C++11 <code>std::to_string</code> konwertuje liczby na łańcuchy.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Testowalność',
                    'html' => 'Dzięki interfejsowi możesz w teście podstawić <code>FakeLogger</code>, który zapisuje komunikaty do wektora. Serwis testujesz bez przechwytywania konsoli i bez zależności od systemu plików.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wstrzyknij logger do serwisu i przełącz implementacje.',
                'instructions' => '<p>Zdefiniuj interfejs <code>Logger</code> z wirtualnym destruktorem i czysto wirtualną metodą <code>log(const std::string&amp;)</code>. <code>ConsoleLogger</code> wypisuje <code>[LOG] tekst</code>, a <code>NullLogger</code> nic nie robi. Klasa <code>Serwis</code> przyjmuje <code>Logger&amp;</code> i w metodzie <code>wykonaj(int n)</code> loguje <code>start</code>, kolejno <code>krok 1</code>…<code>krok n</code> oraz <code>koniec</code>.</p><p>Wczytaj znak trybu (<code>c</code> — konsola, <code>n</code> — cicho) i liczbę <code>n</code>. Dla trybu <code>c</code> wypisz logi, dla <code>n</code> — nic.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "c 2\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <string>

class Logger {
public:
    virtual ~Logger() {}
    virtual void log(const std::string& tekst) = 0;
};

class ConsoleLogger : public Logger {
public:
    void log(const std::string& tekst) override {
        // Wypisz [LOG] tekst
    }
};

class NullLogger : public Logger {
public:
    void log(const std::string&) override {}
};

class Serwis {
public:
    explicit Serwis(Logger& logger) : logger_(logger) {}

    void wykonaj(int n) {
        // Loguj start, kroki i koniec
    }

private:
    Logger& logger_;
};

int main() {
    char tryb;
    int n;
    std::cin >> tryb >> n;

    ConsoleLogger konsola;
    NullLogger cicho;

    if (tryb == 'c') {
        Serwis serwis(konsola);
        serwis.wykonaj(n);
    } else {
        Serwis serwis(cicho);
        serwis.wykonaj(n);
    }

    return 0;
}
CPP,
                'hints' => [
                    'Interfejs: <code>virtual ~Logger() {}</code> oraz <code>virtual void log(const std::string&amp; tekst) = 0;</code>.',
                    'W serwisie wywołuj <code>logger_.log("krok " + std::to_string(i));</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <string>

class Logger {
public:
    virtual ~Logger() {}
    virtual void log(const std::string& tekst) = 0;
};

class ConsoleLogger : public Logger {
public:
    void log(const std::string& tekst) override {
        std::cout << "[LOG] " << tekst << '\n';
    }
};

class NullLogger : public Logger {
public:
    void log(const std::string&) override {}
};

class Serwis {
public:
    explicit Serwis(Logger& logger) : logger_(logger) {}

    void wykonaj(int n) {
        logger_.log("start");
        for (int i = 1; i <= n; ++i) {
            logger_.log("krok " + std::to_string(i));
        }
        logger_.log("koniec");
    }

private:
    Logger& logger_;
};

int main() {
    char tryb;
    int n;
    std::cin >> tryb >> n;

    ConsoleLogger konsola;
    NullLogger cicho;

    if (tryb == 'c') {
        Serwis serwis(konsola);
        serwis.wykonaj(n);
    } else {
        Serwis serwis(cicho);
        serwis.wykonaj(n);
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Tryb konsoli',
                        'mode' => 'output',
                        'stdin' => "c 2\n",
                        'expect' => "[LOG] start\n[LOG] krok 1\n[LOG] krok 2\n[LOG] koniec",
                    ],
                    [
                        'name' => 'Tryb cichy',
                        'mode' => 'output',
                        'stdin' => "n 2\n",
                        'expect' => '',
                    ],
                    [
                        'name' => 'Definiuje interfejs Logger',
                        'mode' => 'source',
                        'pattern' => '~virtual\s+void\s+log\s*\(\s*const\s+std::string\s*&\s*\w*\s*\)\s*=\s*0~',
                        'message' => 'Logger ma mieć czysto wirtualną metodę log.',
                    ],
                    [
                        'name' => 'Wstrzykuje Logger przez referencję',
                        'mode' => 'source',
                        'pattern' => '~explicit\s+Serwis\s*\(\s*Logger\s*&\s*logger\s*\)~',
                        'message' => 'Konstruktor Serwis ma przyjmować Logger&.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'przestrzenie-nazw',
            'title' => 'Przestrzenie nazw',
            'summary' => 'namespace, kwalifikacja i porządek w większym projekcie.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Grupować funkcje w przestrzeni nazw',
                'Odwoływać się do nich kwalifikatorem',
                'Unikać kolizji nazw w dużym kodzie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Przestrzeń nazw (<code>namespace</code>) tworzy zakres dla nazw. Dzięki niej funkcja <code>matma::nwd</code> nie koliduje z <code>nwd</code> z innej biblioteki. Biblioteka standardowa używa <code>std</code>; Twoja domena zasługuje na własną przestrzeń.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'namespace matma',
                    'code' => <<<'CPP'
#include <iostream>

namespace matma {

int nwd(int a, int b) {
    while (b != 0) {
        int tmp = b;
        b = a % b;
        a = tmp;
    }
    return a;
}

int nww(int a, int b) {
    return a / nwd(a, b) * b;
}

}  // namespace matma

int main() {
    std::cout << matma::nwd(12, 18) << '\n';   // 6
    std::cout << matma::nww(4, 6) << '\n';     // 12
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>matma::nwd</code> to w pełni kwalifikowana nazwa.',
                        'Wewnątrz przestrzeni funkcje widzą się nawzajem bez kwalifikatora.',
                        '<code>using matma::nwd;</code> wprowadza jedną nazwę do bieżącego zakresu.',
                        'Unikaj <code>using namespace std;</code> w nagłówkach — powoduje kolizje u wszystkich, którzy ich używają.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Zagnieżdżanie i aliasy',
                    'html' => 'W C++11 zagnieżdżoną przestrzeń zapisujesz <code>namespace a { namespace b { ... } }</code>. Skrót <code>namespace a::b</code> dodano w C++17. Alias <code>namespace mb = matma::b;</code> skraca długie nazwy bez wprowadzania całej przestrzeni.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zdefiniuj nwd i nww w przestrzeni nazw matma.',
                'instructions' => '<p>Utwórz <code>namespace matma</code> z funkcjami <code>int nwd(int a, int b)</code> i <code>int nww(int a, int b)</code>. Wczytaj dwie liczby całkowite i wypisz:</p><pre class="inline-output">nwd: 6
nww: 36</pre><p>Dla <code>12</code> i <code>18</code>. Użyj algorytmu Euklidesa, a <code>nww</code> policz jako <code>a / nwd(a, b) * b</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "12 18\n",
                'starterCode' => <<<'CPP'
#include <iostream>

namespace matma {

int nwd(int a, int b) {
    // Uzupełnij algorytm Euklidesa
    return 0;
}

int nww(int a, int b) {
    // Uzupełnij
    return 0;
}

}

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "nwd: " << matma::nwd(a, b) << '\n';
    std::cout << "nww: " << matma::nww(a, b) << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Euklides: dopóki <code>b != 0</code>, zamień <code>a % b</code> i <code>b</code>.',
                    'Uważaj na kolejność: najpierw zapisz <code>tmp = b</code>, potem <code>b = a % b</code>, na końcu <code>a = tmp</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

namespace matma {

int nwd(int a, int b) {
    while (b != 0) {
        int tmp = b;
        b = a % b;
        a = tmp;
    }
    return a;
}

int nww(int a, int b) {
    return a / nwd(a, b) * b;
}

}

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "nwd: " << matma::nwd(a, b) << '\n';
    std::cout << "nww: " << matma::nww(a, b) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '12 i 18',
                        'mode' => 'output',
                        'stdin' => "12 18\n",
                        'expect' => "nwd: 6\nnww: 36",
                    ],
                    [
                        'name' => 'Liczby względnie pierwsze',
                        'mode' => 'output',
                        'stdin' => "7 5\n",
                        'expect' => "nwd: 1\nnww: 35",
                    ],
                    [
                        'name' => 'Ta sama liczba',
                        'mode' => 'output',
                        'stdin' => "9 9\n",
                        'expect' => "nwd: 9\nnww: 9",
                    ],
                    [
                        'name' => 'Definiuje przestrzeń nazw',
                        'mode' => 'source',
                        'pattern' => '~namespace\s+matma~',
                        'message' => 'Utwórz namespace matma.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'strategia',
            'title' => 'Wzorzec strategii',
            'summary' => 'std::function i wymienne algorytmy.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Przechowywać funkcje w std::function',
                'Wybrać algorytm w czasie działania programu',
                'Unikać rozbudowanych łańcuchów if w logice',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Strategia polega na wyodrębnieniu wymiennego algorytmu. W C++11 nie potrzebujesz do tego całej hierarchii klas — wystarczy <code>std::function</code>, który przechowuje lambdę, funkcję lub obiekt z <code>operator()</code> o zgodnej sygnaturze.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Strategia obliczeń',
                    'code' => <<<'CPP'
#include <functional>
#include <iostream>

int main() {
    std::function<int(int, int)> dzialanie;

    dzialanie = [](int a, int b) { return a + b; };
    std::cout << dzialanie(3, 4) << '\n';   // 7

    dzialanie = [](int a, int b) { return a * b; };
    std::cout << dzialanie(3, 4) << '\n';   // 12
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::function&lt;R(Args...)&gt;</code> opisuje sygnaturę wywołania.',
                        'Pusta <code>std::function</code> rzuca <code>std::bad_function_call</code> przy wywołaniu.',
                        'Sprawdź <code>if (strategia)</code>, zanim ją wywołasz.',
                        'Strategia ukrywa szczegóły algorytmu za wspólnym interfejsem — reszta kodu się nie zmienia.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Strategia a switch',
                    'html' => 'Jeden <code>switch</code> wyboru strategii jest w porządku. Problem zaczyna się, gdy ten sam <code>switch</code> pojawia się w pięciu miejscach. Wtedy wybierz strategię raz i przekazuj gotową funkcję dalej.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wybierz działanie przez std::function.',
                'instructions' => '<p>Zdefiniuj <code>std::function&lt;int(int, int)&gt; strategia</code>. Wczytaj znak operacji i dwie liczby całkowite:</p><ul><li><code>a</code> — dodawanie,</li><li><code>m</code> — mnożenie,</li><li><code>x</code> — maksimum.</li></ul><p>Wypisz:</p><pre class="inline-output">wynik: 12</pre><p>Dla <code>m 3 4</code>. Dla nieznanej operacji wypisz <code>blad</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "m 3 4\n",
                'starterCode' => <<<'CPP'
#include <functional>
#include <iostream>

int main() {
    char operacja;
    int a;
    int b;
    std::cin >> operacja >> a >> b;

    std::function<int(int, int)> strategia;

    // Przypisz odpowiednią lambdę

    if (!strategia) {
        std::cout << "blad\n";
    } else {
        std::cout << "wynik: " << strategia(a, b) << '\n';
    }

    return 0;
}
CPP,
                'hints' => [
                    'Dodawanie: <code>strategia = [](int x, int y) { return x + y; };</code>.',
                    'Maksimum: <code>return x &gt; y ? x : y;</code>.',
                ],
                'solution' => <<<'CPP'
#include <functional>
#include <iostream>

int main() {
    char operacja;
    int a;
    int b;
    std::cin >> operacja >> a >> b;

    std::function<int(int, int)> strategia;

    if (operacja == 'a') {
        strategia = [](int x, int y) { return x + y; };
    } else if (operacja == 'm') {
        strategia = [](int x, int y) { return x * y; };
    } else if (operacja == 'x') {
        strategia = [](int x, int y) { return x > y ? x : y; };
    }

    if (!strategia) {
        std::cout << "blad\n";
    } else {
        std::cout << "wynik: " << strategia(a, b) << '\n';
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Mnożenie',
                        'mode' => 'output',
                        'stdin' => "m 3 4\n",
                        'expect' => 'wynik: 12',
                    ],
                    [
                        'name' => 'Dodawanie',
                        'mode' => 'output',
                        'stdin' => "a -5 8\n",
                        'expect' => 'wynik: 3',
                    ],
                    [
                        'name' => 'Maksimum',
                        'mode' => 'output',
                        'stdin' => "x 9 2\n",
                        'expect' => 'wynik: 9',
                    ],
                    [
                        'name' => 'Nieznana operacja',
                        'mode' => 'output',
                        'stdin' => "z 1 2\n",
                        'expect' => 'blad',
                    ],
                    [
                        'name' => 'Używa std::function',
                        'mode' => 'source',
                        'pattern' => '~std::function\s*<\s*int\s*\(\s*int\s*,\s*int\s*\)\s*>~',
                        'message' => 'Użyj std::function<int(int, int)> jako strategii.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'projekt-analiza-tekstu',
            'title' => 'Projekt: analiza tekstu',
            'summary' => 'Mapa, struktura, sortowanie i raport częstotliwości.',
            'minutes' => 20,
            'xp' => 50,
            'objectives' => [
                'Połączyć mapę, wektor i sortowanie w jeden program',
                'Sortować według dwóch kryteriów w jednym komparatorze',
                'Formatować raport w stabilny, przewidywalny sposób',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Ostatni projekt łączy wszystko: strumienie, mapę, wektor par, sortowanie z lambdą i staranne formatowanie. Zbudujesz raport częstotliwości słów — dokładnie ten sam schemat działa w analizie logów, wyszukiwaniu i statystykach.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Szkielet raportu',
                    'code' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <map>
#include <string>
#include <vector>

int main() {
    std::map<std::string, int> liczniki;
    std::string slowo;
    int wszystkie = 0;

    while (std::cin >> slowo) {
        ++liczniki[slowo];
        ++wszystkie;
    }

    std::vector<std::pair<std::string, int>> wpisy(liczniki.begin(), liczniki.end());

    std::sort(wpisy.begin(), wpisy.end(),
        [](const std::pair<std::string, int>& a, const std::pair<std::string, int>& b) {
            if (a.second != b.second) return a.second > b.second;
            return a.first < b.first;
        });

    std::cout << "slowa: " << wszystkie << '\n';
    std::cout << "unikalne: " << wpisy.size() << '\n';
    for (const auto& wpis : wpisy) {
        std::cout << wpis.first << ": " << wpis.second << '\n';
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Konstruktor <code>vector(begin, end)</code> kopiuje mapę do wektora par.',
                        'Komparator najpierw porównuje częstość malejąco, potem słowo rosnąco.',
                        '<code>std::pair</code> udostępnia pola <code>first</code> i <code>second</code>.',
                        'Raport jest deterministyczny — kolejność nie zależy od kolejności wstawiania.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Dlaczego nie sortować mapy?',
                    'html' => '<code>std::map</code> jest zawsze posortowana po kluczu. Gdy potrzebujesz innego porządku, skopiuj dane do wektora i posortuj go wybranym komparatorem. To standardowy wzorzec „mapa do zliczania, wektor do raportu”.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj raport częstotliwości słów.',
                'instructions' => '<p>Wczytuj słowa aż do końca danych. Policz wystąpienia i wypisz raport:</p><pre class="inline-output">slowa: 5
unikalne: 3
cpp: 2
sie: 2
ucze: 1</pre><p>Najpierw łączna liczba słów, potem liczba unikalnych. Każde słowo w osobnym wierszu, sortowane malejąco po liczbie wystąpień, a przy remisie rosnąco alfabetycznie.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "ucze sie cpp cpp sie\n",
                'starterCode' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <map>
#include <string>
#include <vector>

int main() {
    std::map<std::string, int> liczniki;

    // Wczytuj słowa i zliczaj

    // Zbuduj wektor, posortuj i wypisz raport

    return 0;
}
CPP,
                'hints' => [
                    'Wczytuj przez <code>while (std::cin &gt;&gt; slowo)</code> i zliczaj w mapie.',
                    'Wektor par utwórz przez <code>std::vector&lt;std::pair&lt;std::string, int&gt;&gt; wpisy(liczniki.begin(), liczniki.end());</code>.',
                    'W komparatorze najpierw porównaj <code>second</code>, potem <code>first</code>.',
                ],
                'solution' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <map>
#include <string>
#include <vector>

int main() {
    std::map<std::string, int> liczniki;
    std::string slowo;
    int wszystkie = 0;

    while (std::cin >> slowo) {
        ++liczniki[slowo];
        ++wszystkie;
    }

    std::vector<std::pair<std::string, int>> wpisy(liczniki.begin(), liczniki.end());

    std::sort(wpisy.begin(), wpisy.end(),
        [](const std::pair<std::string, int>& a, const std::pair<std::string, int>& b) {
            if (a.second != b.second) {
                return a.second > b.second;
            }
            return a.first < b.first;
        });

    std::cout << "slowa: " << wszystkie << '\n';
    std::cout << "unikalne: " << wpisy.size() << '\n';
    for (const auto& wpis : wpisy) {
        std::cout << wpis.first << ": " << wpis.second << '\n';
    }
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Remis częstości',
                        'mode' => 'output',
                        'stdin' => "ucze sie cpp cpp sie\n",
                        'expect' => "slowa: 5\nunikalne: 3\ncpp: 2\nsie: 2\nucze: 1",
                    ],
                    [
                        'name' => 'Jedno słowo',
                        'mode' => 'output',
                        'stdin' => "cpp\n",
                        'expect' => "slowa: 1\nunikalne: 1\ncpp: 1",
                    ],
                    [
                        'name' => 'Wiele powtórzeń',
                        'mode' => 'output',
                        'stdin' => "kot pies kot kot pies mysz\n",
                        'expect' => "slowa: 6\nunikalne: 3\nkot: 3\npies: 2\nmysz: 1",
                    ],
                    [
                        'name' => 'Sortuje komparatorem',
                        'mode' => 'source',
                        'pattern' => '~std::sort\s*\(~',
                        'message' => 'Posortuj raport przez std::sort.',
                    ],
                ],
            ],
        ],
    ],
];
