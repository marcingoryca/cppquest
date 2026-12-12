<?php

declare(strict_types=1);

return [
    'id' => 'stl',
    'title' => 'STL: kontenery i algorytmy',
    'subtitle' => 'Vector, string, map i algorytmy standardowe',
    'description' => 'Poznaj bibliotekę standardową: dynamiczne tablice, teksty, słowniki, zbiory oraz algorytmy sortowania i wyszukiwania z lambdami.',
    'outcome' => 'Będziesz dobierać właściwy kontener do problemu i używać algorytmów standardowych zamiast pisać ręczne pętle.',
    'level' => 'Średniozaawansowany',
    'color' => '#22d3ee',
    'icon' => 'layers',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'vector',
            'title' => 'std::vector',
            'summary' => 'Dynamiczna tablica, rozmiar, iteracja i statystyki zbioru.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Tworzyć wektor i dodawać elementy przez push_back',
                'Iterować po wektorze pętlą range-for',
                'Liczyć minimum, maksimum i sumę bez ręcznego indeksowania',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::vector</code> to tablica, która sama zarządza rozmiarem. Dodajesz elementy przez <code>push_back</code>, a wektor przydziela pamięć i przenosi dane, gdy zabraknie miejsca. To domyślny kontener sekwencyjny w C++ — szybki dostęp po indeksie i świetna lokalność pamięci.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe operacje',
                    'code' => <<<'CPP'
#include <iostream>
#include <vector>

int main() {
    std::vector<int> liczby;

    liczby.push_back(10);
    liczby.push_back(25);
    liczby.push_back(7);

    std::cout << "rozmiar: " << liczby.size() << '\n';
    std::cout << "pierwszy: " << liczby.front() << '\n';
    std::cout << "ostatni: " << liczby.back() << '\n';

    for (std::size_t i = 0; i < liczby.size(); ++i) {
        std::cout << liczby[i] << ' ';
    }
    std::cout << '\n';

    for (int wartosc : liczby) {
        std::cout << wartosc * 2 << ' ';
    }
    std::cout << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>size()</code> zwraca liczbę elementów; <code>empty()</code> sprawdza, czy wektor jest pusty.',
                        '<code>liczby[i]</code> nie sprawdza zakresu. <code>liczby.at(i)</code> rzuca wyjątek, gdy indeks jest błędny.',
                        '<code>push_back</code> dodaje na końcu; <code>pop_back</code> usuwa ostatni element.',
                        'Wektor można utworzyć od razu z listą wartości: <code>std::vector&lt;int&gt; v{1, 2, 3};</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Zarezerwuj miejsce z góry',
                    'html' => 'Jeśli znasz przybliżoną liczbę elementów, wywołaj <code>v.reserve(n)</code> przed pętlą. Unikniesz wielokrotnego powiększania bufora i kopiowania danych.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wczytaj liczby do wektora i policz minimum, maksimum oraz sumę.',
                'instructions' => '<p>Wczytaj <code>n</code> (1 ≤ n ≤ 1000), a następnie <code>n</code> liczb całkowitych. Zapisz je w <code>std::vector&lt;int&gt;</code> i wypisz:</p><pre class="inline-output">min: 7
max: 25
suma: 42</pre><p>Przykład dotyczy liczb 10, 25, 7. Użyj wektora — nie wystarczy trzymać statystyk w trzech zmiennych.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n10 25 7\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby;

    // Wczytaj liczby do wektora

    // Policz minimum, maksimum i sumę

    return 0;
}
CPP,
                'hints' => [
                    'Zacznij od <code>int min = liczby[0];</code> i <code>int max = liczby[0];</code> po wczytaniu.',
                    'W pętli porównuj każdy element i dodawaj go do sumy.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby;
    for (int i = 0; i < n; ++i) {
        int wartosc;
        std::cin >> wartosc;
        liczby.push_back(wartosc);
    }

    int min = liczby[0];
    int max = liczby[0];
    int suma = 0;

    for (int wartosc : liczby) {
        if (wartosc < min) min = wartosc;
        if (wartosc > max) max = wartosc;
        suma += wartosc;
    }

    std::cout << "min: " << min << '\n';
    std::cout << "max: " << max << '\n';
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy liczby',
                        'mode' => 'output',
                        'stdin' => "3\n10 25 7\n",
                        'expect' => "min: 7\nmax: 25\nsuma: 42",
                    ],
                    [
                        'name' => 'Jedna liczba',
                        'mode' => 'output',
                        'stdin' => "1\n-5\n",
                        'expect' => "min: -5\nmax: -5\nsuma: -5",
                    ],
                    [
                        'name' => 'Wszystkie ujemne',
                        'mode' => 'output',
                        'stdin' => "4\n-3 -8 -1 -4\n",
                        'expect' => "min: -8\nmax: -1\nsuma: -16",
                    ],
                    [
                        'name' => 'Używa std::vector',
                        'mode' => 'source',
                        'pattern' => '~std::vector\s*<\s*int\s*>\s+liczby~',
                        'message' => 'Przechowaj dane w std::vector<int> o nazwie liczby.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'string-tekst',
            'title' => 'std::string i tekst',
            'summary' => 'getline, wyszukiwanie słów i operacje na łańcuchach.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Wczytywać całą linię przez std::getline',
                'Dzielić tekst na słowa strumieniem std::istringstream',
                'Znajdować najdłuższe słowo i liczyć wyrazy',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::string</code> to dynamiczny łańcuch znaków. Operator <code>&gt;&gt;</code> wczytuje pojedyncze słowo (do białego znaku), a <code>std::getline(std::cin, linia)</code> pobiera całą linię razem ze spacjami. Pamiętaj: po wcześniejszym <code>&gt;&gt;</code> w buforze zostaje znak nowej linii — przed <code>getline</code> trzeba go usunąć.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Liczba słów i najdłuższy wyraz',
                    'code' => <<<'CPP'
#include <iostream>
#include <sstream>
#include <string>

int main() {
    std::string linia;
    std::getline(std::cin, linia);

    std::istringstream strumien(linia);
    std::string slowo;
    int liczbaSlow = 0;
    std::string najdluzsze;

    while (strumien >> slowo) {
        ++liczbaSlow;
        if (slowo.size() > najdluzsze.size()) {
            najdluzsze = slowo;
        }
    }

    std::cout << "slowa: " << liczbaSlow << '\n';
    std::cout << "najdluzsze: " << najdluzsze << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::istringstream</code> pozwala czytać ze łańcucha tak, jak ze strumienia wejściowego.',
                        '<code>slowo.size()</code> zwraca liczbę znaków.',
                        '<code>linia.substr(0, 3)</code> wycina fragment; <code>linia.find("ab")</code> szuka pozycji.',
                        '<code>std::toupper</code> z nagłówka <code>&lt;cctype&gt;</code> zmienia pojedynczy znak na wielką literę.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Pusta linia',
                    'html' => 'Jeśli użytkownik wciśnie Enter bez tekstu, <code>getline</code> zwróci pusty łańcuch, a pętla <code>while (strumien &gt;&gt; slowo)</code> nie wykona się ani razu. Zdecyduj, co wtedy wypisać — w zadaniu przyjmujemy co najmniej jedno słowo.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz słowa w linii i znajdź najdłuższe z nich.',
                'instructions' => '<p>Wczytaj całą linię tekstu przez <code>std::getline</code>. Wypisz liczbę słów oraz najdłuższe słowo:</p><pre class="inline-output">slowa: 4
najdluzsze: CppQuest</pre><p>Załóż, że w linii jest co najmniej jedno słowo. Przy równej długości wybierz pierwsze napotkane. Słowa rozdzielone są spacjami.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "Uczę się C++ w CppQuest\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <sstream>
#include <string>

int main() {
    std::string linia;
    std::getline(std::cin, linia);

    // Podziel linię na słowa i policz je

    return 0;
}
CPP,
                'hints' => [
                    'Utwórz <code>std::istringstream strumien(linia);</code> i czytaj słowa w pętli <code>while (strumien &gt;&gt; slowo)</code>.',
                    'Najdłuższe słowo aktualizuj tylko przy <code>slowo.size() &gt; najdluzsze.size()</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <sstream>
#include <string>

int main() {
    std::string linia;
    std::getline(std::cin, linia);

    std::istringstream strumien(linia);
    std::string slowo;
    std::string najdluzsze;
    int slowa = 0;

    while (strumien >> slowo) {
        ++slowa;
        if (slowo.size() > najdluzsze.size()) {
            najdluzsze = slowo;
        }
    }

    std::cout << "slowa: " << slowa << '\n';
    std::cout << "najdluzsze: " << najdluzsze << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Cztery słowa',
                        'mode' => 'output',
                        'stdin' => "Uczę się C++ w CppQuest\n",
                        'expect' => "slowa: 5\nnajdluzsze: CppQuest",
                    ],
                    [
                        'name' => 'Jedno słowo',
                        'mode' => 'output',
                        'stdin' => "kompilator\n",
                        'expect' => "slowa: 1\nnajdluzsze: kompilator",
                    ],
                    [
                        'name' => 'Remis długości',
                        'mode' => 'output',
                        'stdin' => "ala ma kota\n",
                        'expect' => "slowa: 3\nnajdluzsze: kota",
                    ],
                    [
                        'name' => 'Używa getline',
                        'mode' => 'source',
                        'pattern' => '~std::getline\s*\(\s*std::cin~',
                        'message' => 'Wczytaj całą linię przez std::getline.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'map-set',
            'title' => 'Mapy i zbiory',
            'summary' => 'std::map do zliczania, std::set do unikalnych wartości.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Zliczać wystąpienia kluczy w std::map',
                'Wykorzystywać automatyczne sortowanie mapy',
                'Odróżniać mapę (klucz → wartość) od zbioru (klucze)',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::map&lt;K, V&gt;</code> przechowuje pary klucz–wartość i utrzymuje je posortowane według klucza. Dostęp przez <code>mapa[klucz]</code> tworzy wpis z domyślną wartością, jeśli go nie ma — dlatego <code>++licznik[slowo]</code> to klasyczny idiom zliczania.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zliczanie słów',
                    'code' => <<<'CPP'
#include <iostream>
#include <map>
#include <string>

int main() {
    std::map<std::string, int> liczniki;

    std::string slowo;
    while (std::cin >> slowo) {
        ++liczniki[slowo];
    }

    for (const auto& wpis : liczniki) {
        std::cout << wpis.first << ": " << wpis.second << '\n';
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>wpis.first</code> to klucz, <code>wpis.second</code> to wartość.',
                        'Mapa iteruje w kolejności rosnącej kluczy — dla tekstów alfabetycznie.',
                        '<code>std::set&lt;T&gt;</code> przechowuje tylko klucze, bez duplikatów, również posortowane.',
                        '<code>find(key)</code> zwraca iterator; porównaj go z <code>end()</code>, aby sprawdzić istnienie.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'unordered_map, gdy kolejność nie ma znaczenia',
                    'html' => '<code>std::unordered_map</code> korzysta z tablicy mieszającej i zwykle daje szybszy dostęp, ale nie sortuje kluczy. Wybieraj ją, gdy liczy się wydajność, a <code>std::map</code>, gdy potrzebujesz porządku.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz wystąpienia słów i wypisz je alfabetycznie.',
                'instructions' => '<p>Wczytuj słowa ze standardowego wejścia aż do końca danych (<code>while (std::cin &gt;&gt; slowo)</code>). Policz wystąpienia każdego słowa i wypisz po jednym wierszu w kolejności alfabetycznej:</p><pre class="inline-output">cpp: 2
sie: 1
ucze: 1</pre><p>Format: <code>slowo: liczba</code>. Użyj <code>std::map</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "ucze sie cpp cpp\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <map>
#include <string>

int main() {
    std::map<std::string, int> liczniki;

    // Wczytuj słowa i zliczaj je

    // Wypisz mapę

    return 0;
}
CPP,
                'hints' => [
                    'W pętli <code>while (std::cin &gt;&gt; slowo)</code> wykonaj <code>++liczniki[slowo];</code>.',
                    'Iteruj po mapie przez <code>for (const auto&amp; wpis : liczniki)</code> i wypisz <code>wpis.first</code> oraz <code>wpis.second</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <map>
#include <string>

int main() {
    std::map<std::string, int> liczniki;

    std::string slowo;
    while (std::cin >> slowo) {
        ++liczniki[slowo];
    }

    for (const auto& wpis : liczniki) {
        std::cout << wpis.first << ": " << wpis.second << '\n';
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy różne słowa',
                        'mode' => 'output',
                        'stdin' => "ucze sie cpp cpp\n",
                        'expect' => "cpp: 2\nsie: 1\nucze: 1",
                    ],
                    [
                        'name' => 'Powtórzenia',
                        'mode' => 'output',
                        'stdin' => "ala ala ala kot kot\n",
                        'expect' => "ala: 3\nkot: 2",
                    ],
                    [
                        'name' => 'Jedno słowo',
                        'mode' => 'output',
                        'stdin' => "cpp\n",
                        'expect' => 'cpp: 1',
                    ],
                    [
                        'name' => 'Używa std::map',
                        'mode' => 'source',
                        'pattern' => '~std::map\s*<\s*std::string\s*,\s*int\s*>\s+liczniki~',
                        'message' => 'Użyj std::map<std::string, int> o nazwie liczniki.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'algorytmy',
            'title' => 'Algorytmy i lambdy',
            'summary' => 'sort, count_if, accumulate i wyrażenia lambda.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Sortować kolekcję przez std::sort',
                'Używać lambd jako predykatów',
                'Łączyć algorytmy z iteracją po wynikach',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Nagłówek <code>&lt;algorithm&gt;</code> zawiera gotowe algorytmy: <code>sort</code>, <code>find</code>, <code>count_if</code>, <code>min_element</code>. Zamiast pisać ręczną pętlę, opisujesz <em>co</em> chcesz zrobić. Lambdy (<code>[](int x) { ... }</code>) dostarczają warunek lub sposób porównania bez tworzenia osobnej funkcji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sortowanie i zliczanie',
                    'code' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <vector>

int main() {
    std::vector<int> liczby{5, 2, 9, 1, 7, 4};

    std::sort(liczby.begin(), liczby.end());

    int parzyste = std::count_if(liczby.begin(), liczby.end(),
        [](int x) { return x % 2 == 0; });

    std::cout << "parzyste: " << parzyste << '\n';

    for (int x : liczby) {
        std::cout << x << ' ';
    }
    std::cout << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::sort</code> sortuje rosnąco; własny komparator przekazujesz jako trzeci argument.',
                        'Lambda <code>[](int x) { return x % 2 == 0; }</code> to anonimowa funkcja zwracająca <code>bool</code>.',
                        '<code>std::accumulate</code> z <code>&lt;numeric&gt;</code> sumuje zakres; typ początkowy decyduje o typie wyniku.',
                        '<code>begin()</code> i <code>end()</code> wyznaczają półotwarty zakres <code>[begin, end)</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Komparator dla malejąco',
                    'html' => 'Aby sortować malejąco, przekaż <code>[](int a, int b) { return a &gt; b; }</code>. Dla struktur porównuj wybrane pole, np. <code>[](const Uczen&amp; a, const Uczen&amp; b) { return a.punkty &gt; b.punkty; }</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Posortuj liczby i policz parzyste oraz ich sumę.',
                'instructions' => '<p>Wczytaj <code>n</code>, a potem <code>n</code> liczb całkowitych. Wypisz:</p><pre class="inline-output">posortowane: 1 2 4 7 9
parzyste: 3
suma: 23</pre><p>Liczby w pierwszej linii oddziel spacjami (bez spacji na końcu). Policz parzyste przez <code>std::count_if</code>, a sumę przez <code>std::accumulate</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n9 2 7 4 1\n",
                'starterCode' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <numeric>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    // Posortuj, policz parzyste i sumę

    return 0;
}
CPP,
                'hints' => [
                    'Sortowanie: <code>std::sort(liczby.begin(), liczby.end());</code>.',
                    'Parzyste: <code>std::count_if(liczby.begin(), liczby.end(), [](int x) { return x % 2 == 0; });</code>',
                    'Suma: <code>std::accumulate(liczby.begin(), liczby.end(), 0)</code>.',
                ],
                'solution' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <numeric>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    std::sort(liczby.begin(), liczby.end());

    int parzyste = std::count_if(liczby.begin(), liczby.end(),
        [](int x) { return x % 2 == 0; });
    int suma = std::accumulate(liczby.begin(), liczby.end(), 0);

    std::cout << "posortowane:";
    for (int x : liczby) {
        std::cout << ' ' << x;
    }
    std::cout << '\n';
    std::cout << "parzyste: " << parzyste << '\n';
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Pięć liczb',
                        'mode' => 'output',
                        'stdin' => "5\n9 2 7 4 1\n",
                        'expect' => "posortowane: 1 2 4 7 9\nparzyste: 2\nsuma: 23",
                    ],
                    [
                        'name' => 'Wszystkie nieparzyste',
                        'mode' => 'output',
                        'stdin' => "3\n5 1 3\n",
                        'expect' => "posortowane: 1 3 5\nparzyste: 0\nsuma: 9",
                    ],
                    [
                        'name' => 'Jedna liczba',
                        'mode' => 'output',
                        'stdin' => "1\n42\n",
                        'expect' => "posortowane: 42\nparzyste: 1\nsuma: 42",
                    ],
                    [
                        'name' => 'Używa std::sort',
                        'mode' => 'source',
                        'pattern' => '~std::sort\s*\(~',
                        'message' => 'Posortuj kolekcję algorytmem std::sort.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'iteratory',
            'title' => 'Iteratory i auto',
            'summary' => 'begin, end, reverse iteratory i pętla range-for.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Rozumieć iterator jako uogólniony wskaźnik do elementu',
                'Iterować w obie strony przez rbegin i rend',
                'Stosować auto i const auto& w pętlach',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Iterator wskazuje element kolekcji i pozwala przechodzić do następnego (<code>++it</code>) lub poprzedniego (<code>--it</code>). Kontenery udostępniają <code>begin()</code> i <code>end()</code>, a także wersje odwrotne <code>rbegin()</code> i <code>rend()</code>. Dzięki iteratorom te same algorytmy działają na wektorze, liście i mapie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Iteracja w obie strony',
                    'code' => <<<'CPP'
#include <iostream>
#include <vector>

int main() {
    std::vector<int> liczby{1, 2, 3, 4};

    for (auto it = liczby.begin(); it != liczby.end(); ++it) {
        std::cout << *it << ' ';
    }
    std::cout << '\n';

    for (auto it = liczby.rbegin(); it != liczby.rend(); ++it) {
        std::cout << *it << ' ';
    }
    std::cout << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>*it</code> daje dostęp do elementu, na który wskazuje iterator.',
                        '<code>auto</code> pozwala kompilatorowi wywnioskować typ iteratora — nie musisz pisać <code>std::vector&lt;int&gt;::iterator</code>.',
                        '<code>const auto&amp;</code> w range-for unika kopii i blokuje modyfikację.',
                        '<code>std::distance(begin, end)</code> zwraca liczbę elementów w zakresie.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie modyfikuj kolekcji w trakcie iteracji',
                    'html' => 'Dodanie lub usunięcie elementu może unieważnić iteratory — dalsza pętla będzie czytać zwolnioną pamięć. Jeśli musisz zmienić rozmiar, zbierz indeksy do usunięcia i wykonaj operację po zakończeniu iteracji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wypisz liczby w odwrotnej kolejności, używając iteratorów odwrotnych.',
                'instructions' => '<p>Wczytaj <code>n</code>, a potem <code>n</code> liczb całkowitych. Wypisz je w odwrotnej kolejności w jednej linii, oddzielone spacjami:</p><pre class="inline-output">odwrotnie: 4 3 2 1</pre><p>Następnie wypisz pierwszy i ostatni element oryginalnej kolekcji:</p><pre class="inline-output">pierwszy: 1
ostatni: 4</pre><p>Użyj <code>rbegin()</code> i <code>rend()</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "4\n1 2 3 4\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    std::cout << "odwrotnie:";
    // Iteruj od końca

    // Wypisz pierwszy i ostatni

    return 0;
}
CPP,
                'hints' => [
                    'Pętla: <code>for (auto it = liczby.rbegin(); it != liczby.rend(); ++it)</code>.',
                    'Pierwszy element to <code>liczby.front()</code>, ostatni <code>liczby.back()</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    std::cout << "odwrotnie:";
    for (auto it = liczby.rbegin(); it != liczby.rend(); ++it) {
        std::cout << ' ' << *it;
    }
    std::cout << '\n';

    std::cout << "pierwszy: " << liczby.front() << '\n';
    std::cout << "ostatni: " << liczby.back() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Cztery liczby',
                        'mode' => 'output',
                        'stdin' => "4\n1 2 3 4\n",
                        'expect' => "odwrotnie: 4 3 2 1\npierwszy: 1\nostatni: 4",
                    ],
                    [
                        'name' => 'Jedna liczba',
                        'mode' => 'output',
                        'stdin' => "1\n7\n",
                        'expect' => "odwrotnie: 7\npierwszy: 7\nostatni: 7",
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "3\n-1 0 5\n",
                        'expect' => "odwrotnie: 5 0 -1\npierwszy: -1\nostatni: 5",
                    ],
                    [
                        'name' => 'Używa iteratorów odwrotnych',
                        'mode' => 'source',
                        'pattern' => '~\.rbegin\s*\(\s*\)~',
                        'message' => 'Użyj rbegin() do iteracji od końca.',
                    ],
                ],
            ],
        ],
    ],
];
