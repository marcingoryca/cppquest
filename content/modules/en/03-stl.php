<?php

declare(strict_types=1);

return [
    'id' => 'stl',
    'title' => 'STL: containers and algorithms',
    'subtitle' => 'Vector, string, map and standard algorithms',
    'description' => 'Explore the standard library: dynamic arrays, texts, dictionaries, sets, and sorting and search algorithms with lambdas.',
    'outcome' => 'You will choose the right container for the problem and use standard algorithms instead of writing manual loops.',
    'level' => 'Intermediate',
    'color' => '#22d3ee',
    'icon' => 'layers',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'vector',
            'title' => 'std::vector',
            'summary' => 'Dynamic array, size, iteration and set statistics.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Create a vector and add elements via push_back',
                'Iterate over a vector with a range-for loop',
                'Count minimum, maximum and sum without manual indexing',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::vector </code> is an array that manages its own size. You add elements via <code>push_back </code> and the vector allocates memory and moves data when it runs out of space. This is the default sequential container in C++ — fast index access and great memory locality.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic operations',
                    'code' => '#include <iostream>
#include <vector>

int main() {
    std::vector<int> liczby;

    liczby.push_back(10);
    liczby.push_back(25);
    liczby.push_back(7);

    std::cout << "rozmiar: " << liczby.size() << \'\\n\';
    std::cout << "pierwszy: " << liczby.front() << \'\\n\';
    std::cout << "ostatni: " << liczby.back() << \'\\n\';

    for (std::size_t i = 0; i < liczby.size(); ++i) {
        std::cout << liczby[i] << \' \';
    }
    std::cout << \'\\n\';

    for (int wartosc : liczby) {
        std::cout << wartosc * 2 << \' \';
    }
    std::cout << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>size()</code> returns the number of elements; <code>empty()</code> checks if the vector is empty.',
                        '<code>liczby[i]</code> does not check the range. <code>liczby.at(i)</code> throws an exception when the index is invalid.',
                        '<code>push_back </code> adds at the end; <code>pop_back </code> removes the last element.',
                        'The vector can be created immediately with a list of values: <code>std::vector&lt;int&gt; v{1, 2, 3}; </code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Reserve your place in advance',
                    'html' => 'If you know the approximate number of elements, call <code>v.reserve(n)</code> before the loop. You will avoid expanding the buffer and copying data multiple times.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Load the numbers into the vector and calculate the minimum, maximum and sum.',
                'instructions' => '<p>Load <code>n </code> (1 ≤ n ≤ 1000) and then <code>n </code> integers. Save them in <code>std::vector&lt;int&gt; </code> and print:</p><pre class="inline-output">min: 7
max: 25
suma: 42 </pre><p>The example concerns the numbers 10, 25, 7. Use a vector — it is not enough to store statistics in three variables.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
10 25 7',
                'starterCode' => '#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby;

    // Load numbers into a vector

    // Count the minimum, maximum and sum

    return 0;
}',
                'hints' => [
                    'Start with <code>int min = liczby[0]; </code> and <code>int max = liczby[0]; </code> after loading.',
                    'In a loop, compare each element and add it to the sum.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "min: " << min << \'\\n\';
    std::cout << "max: " << max << \'\\n\';
    std::cout << "suma: " << suma << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three numbers',
                        'mode' => 'output',
                        'stdin' => '3
10 25 7
',
                        'expect' => 'min: 7
max: 25
suma: 42',
                    ],
                    [
                        'name' => 'One number',
                        'mode' => 'output',
                        'stdin' => '1
-5
',
                        'expect' => 'min: -5
max: -5
suma: -5',
                    ],
                    [
                        'name' => 'All negative',
                        'mode' => 'output',
                        'stdin' => '4
-3 -8 -1 -4
',
                        'expect' => 'min: -8
max: -1
suma: -16',
                    ],
                    [
                        'name' => 'Uses std::vector',
                        'mode' => 'source',
                        'pattern' => '~std::vector\\s*<\\s*int\\s*>\\s+liczby~',
                        'message' => 'Store data in std::vector<int> named number.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'string-tekst',
            'title' => 'std::string and text',
            'summary' => 'getline, word searches and string operations.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Read the entire line via std::getline',
                'Split text into words with std::istringstream',
                'Find the longest word and count the words',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::string </code> is a dynamic string. The <code>&gt;&gt; </code> operator loads a single word (up to white space), and <code>std::getline(std::cin, linia)</code> loads the entire line including spaces. Remember: after the previous <code>&gt;&gt; </code>, a newline character remains in the buffer — it must be removed before <code>getline </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Number of words and longest word',
                    'code' => '#include <iostream>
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

    std::cout << "slowa: " << liczbaSlow << \'\\n\';
    std::cout << "najdluzsze: " << najdluzsze << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::istringstream </code> allows reading from a string as from an input stream.',
                        '<code>slowo.size()</code> returns the number of characters.',
                        '<code>linia.substr(0, 3)</code> cuts a fragment; <code>linia.find("ab")</code> is looking for an item.',
                        '<code>std::toupper </code> from the <code>&lt;cctype&gt; </code> header changes a single character to uppercase.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Blank line',
                    'html' => 'If the user presses Enter without text, <code>getline </code> will return an empty string and the <code>while (strumien &gt;&gt; slowo)</code> loop will not execute even once. Decide what to write then — we accept at least one word in the task.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the words in a line and find the longest ones.',
                'instructions' => '<p>Load an entire line of text with <code>std::getline </code>. List the number of words and the longest word:</p><pre class="inline-output">slowa: 4
najdluzsze: CppQuest </pre><p>Assume that there is at least one word per line. If they are of equal length, choose the first one you encounter. Words are separated by spaces.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'I\'m learning C++ on CppQuest',
                'starterCode' => '#include <iostream>
#include <sstream>
#include <string>

int main() {
    std::string linia;
    std::getline(std::cin, linia);

    // Divide the line into words and count them

    return 0;
}',
                'hints' => [
                    'Create <code>std::istringstream strumien(linia); </code> and read the words in the <code>while (strumien &gt;&gt; slowo)</code> loop.',
                    'Update longest word only with <code>slowo.size() &gt; najdluzsze.size()</code>.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "slowa: " << slowa << \'\\n\';
    std::cout << "najdluzsze: " << najdluzsze << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Four words',
                        'mode' => 'output',
                        'stdin' => 'Uczę się C++ w CppQuest
',
                        'expect' => 'slowa: 5
najdluzsze: CppQuest',
                    ],
                    [
                        'name' => 'One word',
                        'mode' => 'output',
                        'stdin' => 'kompilator
',
                        'expect' => 'slowa: 1
najdluzsze: kompilator',
                    ],
                    [
                        'name' => 'Tie in length',
                        'mode' => 'output',
                        'stdin' => 'ala ma kota
',
                        'expect' => 'slowa: 3
najdluzsze: kota',
                    ],
                    [
                        'name' => 'Uses getline',
                        'mode' => 'source',
                        'pattern' => '~std::getline\\s*\\(\\s*std::cin~',
                        'message' => 'Read the entire line via std::getline.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'map-set',
            'title' => 'Maps and collections',
            'summary' => 'std::map for counting, std::set for unique values.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Count key occurrences in std::map',
                'Use automatic map sorting',
                'Distinguish map (key → value) from set (keys)',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::map&lt;K, V&gt; </code> stores key-value pairs and keeps them sorted by key. Access via <code>mapa[klucz]</code> creates an entry with a default value if there is none — therefore <code>++licznik[slowo]</code> is a classic counting idiom.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Word count',
                    'code' => '#include <iostream>
#include <map>
#include <string>

int main() {
    std::map<std::string, int> liczniki;

    std::string slowo;
    while (std::cin >> slowo) {
        ++liczniki[slowo];
    }

    for (const auto& wpis : liczniki) {
        std::cout << wpis.first << ": " << wpis.second << \'\\n\';
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>wpis.first </code> is the key, <code>wpis.second </code> is the value.',
                        'The map iterates in ascending order of the keys — alphabetically for texts.',
                        '<code>std::set&lt;T&gt; </code> stores only keys, no duplicates, also sorted.',
                        '<code>find(key)</code> returns iterator; compare it with <code>end()</code> to check for existence.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'unordered_map when order does not matter',
                    'html' => '<code>std::unordered_map </code> uses a hash table and usually gives faster access, but does not sort keys. Choose it when performance matters and <code>std::map </code> when you need order.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the occurrences of the words and list them alphabetically.',
                'instructions' => '<p>Read words from standard input until the end of the data (<code>while (std::cin &gt;&gt; slowo)</code>). Count the occurrences of each word and write one line at a time in alphabetical order:</p><pre class="inline-output">cpp: 2
sie: 1
ucze: 1 </pre><p>Format: <code>slowo: liczba </code>. Use <code>std::map </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'I\'m learning cpp cpp',
                'starterCode' => '#include <iostream>
#include <map>
#include <string>

int main() {
    std::map<std::string, int> liczniki;

    // Load words and count them

    // Output the map

    return 0;
}',
                'hints' => [
                    'In the <code>while (std::cin &gt;&gt; slowo)</code> loop, execute <code>++liczniki[slowo]; </code>.',
                    'Iterate over the map with <code>for (const auto&amp; wpis : liczniki)</code> and print <code>wpis.first </code> and <code>wpis.second </code>.',
                ],
                'solution' => '#include <iostream>
#include <map>
#include <string>

int main() {
    std::map<std::string, int> liczniki;

    std::string slowo;
    while (std::cin >> slowo) {
        ++liczniki[slowo];
    }

    for (const auto& wpis : liczniki) {
        std::cout << wpis.first << ": " << wpis.second << \'\\n\';
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three different words',
                        'mode' => 'output',
                        'stdin' => 'ucze sie cpp cpp
',
                        'expect' => 'cpp: 2
sie: 1
ucze: 1',
                    ],
                    [
                        'name' => 'Repetitions',
                        'mode' => 'output',
                        'stdin' => 'ala ala ala kot kot
',
                        'expect' => 'ala: 3
kot: 2',
                    ],
                    [
                        'name' => 'One word',
                        'mode' => 'output',
                        'stdin' => 'cpp
',
                        'expect' => 'cpp: 1',
                    ],
                    [
                        'name' => 'Uses std::map',
                        'mode' => 'source',
                        'pattern' => '~std::map\\s*<\\s*std::string\\s*,\\s*int\\s*>\\s+liczniki~',
                        'message' => 'Use std::map<std::string, int> called counters.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'algorytmy',
            'title' => 'Algorithms and lambdas',
            'summary' => 'sort, count_if, accumulate and lambda expressions.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Sort the collection by std::sort',
                'Use lambdas as predicates',
                'Combine algorithms with iterating over results',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>&lt;algorithm&gt; </code> header contains ready-made algorithms: <code>sort </code>, <code>find </code>, <code>count_if </code>, <code>min_element </code>. Instead of writing a manual loop, you describe <em>what </em> you want to do. Lambdas (<code>[](int x) { ... }</code>) provide a condition or comparison method without creating a separate function.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sorting and counting',
                    'code' => '#include <algorithm>
#include <iostream>
#include <vector>

int main() {
    std::vector<int> liczby{5, 2, 9, 1, 7, 4};

    std::sort(liczby.begin(), liczby.end());

    int parzyste = std::count_if(liczby.begin(), liczby.end(),
        [](int x) { return x % 2 == 0; });

    std::cout << "parzyste: " << parzyste << \'\\n\';

    for (int x : liczby) {
        std::cout << x << \' \';
    }
    std::cout << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::sort </code> sorts ascending; you pass your own comparator as the third argument.',
                        'Lambda <code>[](int x) { return x % 2 == 0; }</code> is an anonymous function that returns <code>bool </code>.',
                        '<code>std::accumulate </code> with <code>&lt;numeric&gt; </code> sums a range; the initial type determines the type of the result.',
                        '<code>begin()</code> and <code>end()</code> define the semi-open range <code>[begin, end)</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Comparator for descending',
                    'html' => 'To sort descending, pass <code>[](int a, int b) { return a &gt; b; }</code>. For structures, compare the selected field, e.g. <code>[](const Uczen&amp; a, const Uczen&amp; b) { return a.punkty &gt; b.punkty; }</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Sort the numbers and count the even numbers and their sum.',
                'instructions' => '<p>Load <code>n </code> and then <code>n </code> integers. Output:</p><pre class="inline-output">posortowane: 1 2 4 7 9
parzyste: 3
suma: 23 </pre><p>Separate the numbers in the first line with spaces (no spaces at the end). Count even numbers with <code>std::count_if </code> and sum with <code>std::accumulate </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5
9 2 7 4 1',
                'starterCode' => '#include <algorithm>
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

    // Sort, count evens and sum

    return 0;
}',
                'hints' => [
                    'Sort: <code>std::sort(liczby.begin(), liczby.end()); </code>.',
                    'Even: <code>std::count_if(liczby.begin(), liczby.end(), [](int x) { return x % 2 == 0; }); </code>',
                    'Total: <code>std::accumulate(liczby.begin(), liczby.end(), 0)</code>.',
                ],
                'solution' => '#include <algorithm>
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
        std::cout << \' \' << x;
    }
    std::cout << \'\\n\';
    std::cout << "parzyste: " << parzyste << \'\\n\';
    std::cout << "suma: " << suma << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Five numbers',
                        'mode' => 'output',
                        'stdin' => '5
9 2 7 4 1
',
                        'expect' => 'posortowane: 1 2 4 7 9
parzyste: 2
suma: 23',
                    ],
                    [
                        'name' => 'All odd numbers',
                        'mode' => 'output',
                        'stdin' => '3
5 1 3
',
                        'expect' => 'posortowane: 1 3 5
parzyste: 0
suma: 9',
                    ],
                    [
                        'name' => 'One number',
                        'mode' => 'output',
                        'stdin' => '1
42
',
                        'expect' => 'posortowane: 42
parzyste: 1
suma: 42',
                    ],
                    [
                        'name' => 'Uses std::sort',
                        'mode' => 'source',
                        'pattern' => '~std::sort\\s*\\(~',
                        'message' => 'Sort the collection using the std::sort algorithm.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'iteratory',
            'title' => 'Iterators and auto',
            'summary' => 'begin, end, reverse iterators and range-for loop.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Understand an iterator as a generalized pointer to an element',
                'Iterate back and forth through rbegin and rend',
                'Use auto and const auto& in loops',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An iterator points to an item in the collection and allows you to move to the next (<code>++it </code>) or previous (<code>--it </code>) item. Containers provide <code>begin()</code> and <code>end()</code>, as well as reverse versions <code>rbegin()</code> and <code>rend()</code>. With iterators, the same algorithms work on vector, list and map.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Iterate both ways',
                    'code' => '#include <iostream>
#include <vector>

int main() {
    std::vector<int> liczby{1, 2, 3, 4};

    for (auto it = liczby.begin(); it != liczby.end(); ++it) {
        std::cout << *it << \' \';
    }
    std::cout << \'\\n\';

    for (auto it = liczby.rbegin(); it != liczby.rend(); ++it) {
        std::cout << *it << \' \';
    }
    std::cout << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>*it </code> gives access to the element the iterator points to.',
                        '<code>auto </code> allows the compiler to infer the type of the iterator — you don\'t have to write <code>std::vector&lt;int&gt;::iterator </code>.',
                        '<code>const auto&amp; </code> in range-for avoids copies and blocks modification.',
                        '<code>std::distance(begin, end)</code> returns the number of elements in the range.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Do not modify the collection during iteration',
                    'html' => 'Adding or removing an element may invalidate the iterators — the next loop will read the freed memory. If you need to resize, collect the indexes to remove and perform the operation after iteration is complete.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Print numbers in reverse order using reverse iterators.',
                'instructions' => '<p>Load <code>n </code> and then <code>n </code> integers. Print them in reverse order on one line, separated by spaces:</p><pre class="inline-output">odwrotnie: 4 3 2 1 </pre><p>Then print the first and last elements of the original collection:</p><pre class="inline-output">pierwszy: 1
ostatni: 4 </pre><p>Use <code>rbegin()</code> and <code>rend()</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '4
1 2 3 4',
                'starterCode' => '#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    std::cout << "odwrotnie:";
    // Iterate backwards

    // List the first and last

    return 0;
}',
                'hints' => [
                    'Loop: <code>for (auto it = liczby.rbegin(); it != liczby.rend(); ++it)</code>.',
                    'The first element is <code>liczby.front()</code>, the last element is <code>liczby.back()</code>.',
                ],
                'solution' => '#include <iostream>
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
        std::cout << \' \' << *it;
    }
    std::cout << \'\\n\';

    std::cout << "pierwszy: " << liczby.front() << \'\\n\';
    std::cout << "ostatni: " << liczby.back() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Four numbers',
                        'mode' => 'output',
                        'stdin' => '4
1 2 3 4
',
                        'expect' => 'odwrotnie: 4 3 2 1
pierwszy: 1
ostatni: 4',
                    ],
                    [
                        'name' => 'One number',
                        'mode' => 'output',
                        'stdin' => '1
7
',
                        'expect' => 'odwrotnie: 7
pierwszy: 7
ostatni: 7',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '3
-1 0 5
',
                        'expect' => 'odwrotnie: 5 0 -1
pierwszy: -1
ostatni: 5',
                    ],
                    [
                        'name' => 'Uses reverse iterators',
                        'mode' => 'source',
                        'pattern' => '~\\.rbegin\\s*\\(\\s*\\)~',
                        'message' => 'Use rbegin() to iterate backwards.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
