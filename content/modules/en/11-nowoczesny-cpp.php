<?php

declare(strict_types=1);

return [
    'id' => 'nowoczesny-cpp',
    'title' => 'Modern C++',
    'subtitle' => 'C++14, 17, 20, 23 and 26',
    'description' => 'Go beyond C++11: structured bindings, concepts, ranges, std::span, std::format and std::expected — with compilation in newer modes.',
    'outcome' => 'You will consciously use modern language facilities and know what to expect from the compiler.',
    'level' => 'Expert',
    'color' => '#e879f9',
    'icon' => 'sparkles',
    'standard' => 'c++20',
    'lessons' => [
        [
            'id' => 'cpp17-udogodnienia',
            'title' => 'C++14 and C++17 in practice',
            'summary' => 'Structured bindings, std::optional and if constexpr.',
            'minutes' => 18,
            'xp' => 40,
            'standard' => 'c++17',
            'objectives' => [
                'Unpack pairs and tuples via structured bindings',
                'Express no value with std::optional',
                'Use if constexpr to select a branch in a template',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++14 and C++17 added small but very practical improvements. <strong>Structured bindings </strong> allow you to unpack a pair or structure into named variables. <strong>std::optional<T></strong> models a value that may not exist — no magic numbers or empty pointers. <strong>if constexpr </strong> selects a code branch at compile time.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'C++17: cleaner code',
                    'code' => '#include <iostream>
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
    std::cout << a << \' \' << b << \'\\n\';

    if (auto wynik = podziel(a, b)) {
        std::cout << "iloraz: " << *wynik << \'\\n\';
    } else {
        std::cout << "brak wyniku\\n";
    }

    std::cout << opis(5) << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>auto [a, b] = para; </code> creates two variables from the fields of the pair.',
                        '<code>std::optional&lt;int&gt; </code> holds either a value or <code>std::nullopt </code>.',
                        'Checking <code>if (wynik)</code> converts optional to <code>bool </code>; you read the value by <code>*wynik </code>.',
                        '<code>if constexpr </code> discards the inactive branch before compilation.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Why not an exception?',
                    'html' => 'Missing a division by zero result is a normal business case, not a failure. <code>std::optional </code> communicates this in type: the caller must decide what to do about the missing value.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Use structured bindings and std::optional for safe partitioning.',
                'instructions' => '<p>Write a function <code>std::optional&lt;int&gt; podziel(int a, int b)</code> that returns <code>std::nullopt </code> for <code>b == 0 </code>. Load two numbers, unpack them from the pair through structured bindings and print:</p><pre class="inline-output">iloraz: 3 </pre><p>For division by zero:</p><pre class="inline-output">brak </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '7 2',
                'starterCode' => '#include <iostream>
#include <optional>
#include <utility>

std::optional<int> podziel(int a, int b) {
    // Return nullopt for b == 0
    return std::nullopt;
}

int main() {
    int x;
    int y;
    std::cin >> x >> y;

    auto [a, b] = std::pair<int, int>{x, y};

    // Call divide and print the result

    return 0;
}',
                'hints' => [
                    'In the function: <code>if (b == 0) return std::nullopt; </code>, and finally <code>return a / b; </code>.',
                    'Check <code>if (auto wynik = podziel(a, b))</code> and print <code>*wynik </code>.',
                ],
                'solution' => '#include <iostream>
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
        std::cout << "iloraz: " << *wynik << \'\\n\';
    } else {
        std::cout << "brak\\n";
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => '7 by 2',
                        'mode' => 'output',
                        'stdin' => '7 2
',
                        'expect' => 'iloraz: 3',
                    ],
                    [
                        'name' => 'Division by zero',
                        'mode' => 'output',
                        'stdin' => '7 0
',
                        'expect' => 'brak',
                    ],
                    [
                        'name' => 'Negative result',
                        'mode' => 'output',
                        'stdin' => '-9 4
',
                        'expect' => 'iloraz: -2',
                    ],
                    [
                        'name' => 'Uses structured bindings',
                        'mode' => 'source',
                        'pattern' => '~auto\\s*\\[\\s*a\\s*,\\s*b\\s*\\]~',
                        'message' => 'Unpack the pair by auto [a, b].',
                    ],
                    [
                        'name' => 'Uses std::optional',
                        'mode' => 'source',
                        'pattern' => '~std::optional\\s*<\\s*int\\s*>~',
                        'message' => 'The function should return std::optional<int>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp20-koncepty',
            'title' => 'Concepts and ranges (C++20)',
            'summary' => 'Template limitations and lazy range processing.',
            'minutes' => 20,
            'xp' => 45,
            'standard' => 'c++20',
            'objectives' => [
                'Constrain the template with the std::integral concept',
                'Build a ranges pipeline with filter and transform',
                'Iterate over the result without creating a copy of the collection',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++20 introduced <strong>concepts </strong> — named requirements for types. Instead of mysterious template errors, the compiler simply says that the type does not match <code>std::integral </code>. <strong>Ranges </strong> allow you to combine operations into a pipeline: <code>dane | views::filter | views::transform </code>, without manual iterators.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'The ranges concept and pipeline',
                    'code' => '#include <concepts>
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
        std::cout << wartosc << \' \';
    }
    std::cout << \'\\n\' << podwoj(21) << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>template &lt;std::integral T&gt; </code> only allows integral types.',
                        '<code>std::views::filter </code> allows elements that match the predicate.',
                        '<code>std::views::transform </code> transforms each element.',
                        'The pipeline is lazy — elements are counted as it iterates, without creating an intermediate vector.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Concepts are documentation',
                    'html' => 'The concept describes the contract in the code, not in the comment. The reader immediately knows that the function takes an integral type. The compiler reports an error on invocation, not deep within the expanded template.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Use the std::integral concept and the ranges pipeline.',
                'instructions' => '<p>Load <code>n </code> and <code>n </code> integers. Define the template <code>podwoj </code> delimited by the concept <code>std::integral </code>. Build a pipeline that selects even numbers and multiplies them by 10. Print the result on one line, separated by spaces:</p><pre class="inline-output">20 40 60 </pre><p>For input <code>1 2 3 4 5 6 </code>. Finally, print <code>podwoj(21)</code> on the second line.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '6
1 2 3 4 5 6',
                'starterCode' => '#include <concepts>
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

    // Build a filter + transform pipeline

    // Print the result and double(21)

    return 0;
}',
                'hints' => [
                    'Pipeline: <code>liczby | std::views::filter(...) | std::views::transform(...)</code>.',
                    'Output the elements by looping <code>for (int wartosc : wynik)</code> with a space after each one (except the last one — you can use a counter).',
                ],
                'solution' => '#include <concepts>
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
            std::cout << \' \';
        }
        std::cout << wartosc;
        pierwszy = false;
    }
    std::cout << \'\\n\';
    std::cout << podwoj(21) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Numbers 1–6',
                        'mode' => 'output',
                        'stdin' => '6
1 2 3 4 5 6
',
                        'expect' => '20 40 60
42',
                    ],
                    [
                        'name' => 'No even numbers',
                        'mode' => 'output',
                        'stdin' => '3
1 3 5
',
                        'expect' => '
42',
                    ],
                    [
                        'name' => 'All even numbers',
                        'mode' => 'output',
                        'stdin' => '3
2 4 8
',
                        'expect' => '20 40 80
42',
                    ],
                    [
                        'name' => 'Uses a concept',
                        'mode' => 'source',
                        'pattern' => '~template\\s*<\\s*std::integral\\s+T\\s*>~',
                        'message' => 'Restrict template by std::integral.',
                    ],
                    [
                        'name' => 'Uses ranges',
                        'mode' => 'source',
                        'pattern' => '~std::views::filter~',
                        'message' => 'Build a pipeline with std::views::filter.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp20-span',
            'title' => 'std::span (C++20)',
            'summary' => 'Safe view of a contiguous piece of memory.',
            'minutes' => 18,
            'xp' => 40,
            'standard' => 'c++20',
            'objectives' => [
                'Take std::span instead of pointer and size',
                'Call a function with a vector and a collection fragment',
                'Understand that span does not own the data',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::span&lt;T&gt; </code> is a lightweight view of a contiguous chunk of memory: pointer plus size, but in one safe type. A function taking <code>std::span&lt;const int&gt; </code> works with a vector, a C array, and a <code>first(3)</code> fragment — without templates and without losing size information.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sum over span',
                    'code' => '#include <iostream>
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

    std::cout << suma(liczby) << \'\\n\';          // 15
    std::cout << suma(liczby.first(3)) << \'\\n\'; // 6
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::span </code> does not copy data — you pass the view.',
                        '<code>span&lt;const int&gt; </code> does not allow modifying elements.',
                        '<code>first(n)</code> and <code>last(n)</code> create subviews without copying.',
                        'Don\'t return span to local data — the data will disappear and the view will remain.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Span is not the owner',
                    'html' => 'Span does not extend the life of data. If the vector is destroyed or enlarged (reallocation), the previous span will point to stale memory. Store spany only for the duration of the function call.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the sum of the entire collection and its first three elements.',
                'instructions' => '<p>Define the function <code>long long suma(std::span&lt;const int&gt; dane)</code>. Load <code>n </code> (n ≥ 3) and <code>n </code> integers. Output:</p><pre class="inline-output">suma: 15
pierwsze: 6 </pre><p>"first" is the sum of the first three elements — use <code>dane.first(3)</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5
1 2 3 4 5',
                'starterCode' => '#include <iostream>
#include <span>
#include <vector>

long long suma(std::span<const int> dane) {
    long long wynik = 0;
    // Sum the items
    return wynik;
}

int main() {
    int n;
    std::cin >> n;

    std::vector<int> liczby(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> liczby[i];
    }

    // Write the sum of the whole and the first three

    return 0;
}',
                'hints' => [
                    'In the function, iterate over <code>dane </code> with a range-for loop.',
                    'Subview: <code>liczby.first(3)</code> or <code>std::span&lt;const int&gt;(liczby).first(3)</code>.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "suma: " << suma(widok) << \'\\n\';
    std::cout << "pierwsze: " << suma(widok.first(3)) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Five numbers',
                        'mode' => 'output',
                        'stdin' => '5
1 2 3 4 5
',
                        'expect' => 'suma: 15
pierwsze: 6',
                    ],
                    [
                        'name' => 'Exactly three numbers',
                        'mode' => 'output',
                        'stdin' => '3
10 20 30
',
                        'expect' => 'suma: 60
pierwsze: 60',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '4
-5 2 3 10
',
                        'expect' => 'suma: 10
pierwsze: 0',
                    ],
                    [
                        'name' => 'Uses std::span',
                        'mode' => 'source',
                        'pattern' => '~std::span\\s*<\\s*const\\s+int\\s*>~',
                        'message' => 'The sum function is supposed to take std::span<const int>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp23-format-expected',
            'title' => 'std::format and std::expected (C++23)',
            'summary' => 'Text formatting and results with possible error.',
            'minutes' => 20,
            'xp' => 45,
            'standard' => 'c++23',
            'objectives' => [
                'Format numbers using std::format',
                'Return a value or error via std::expected',
                'Handle the error without exceptions',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++20 brought <code>std::format </code> — secure, fast Python-style formatting. C++23 adds <code>std::expected&lt;T, E&gt; </code>: result or value or error. This is an ideal combination for functions that may fail, but failure is part of the normal flow.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Formatting and expected result',
                    'code' => '#include <expected>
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
        std::cout << std::format("wynik: {:.2f}\\n", *wynik);
    } else {
        std::cout << std::format("blad: {}\\n", wynik.error());
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::format("{}", x)</code> inserts the value in place of the brackets.',
                        '<code>{:.2f}</code> denotes two digits after the decimal point in floating point format.',
                        '<code>std::expected </code> you check with the condition <code>if (wynik)</code>.',
                        'You can read the error by <code>wynik.error()</code>, the value by <code>*wynik </code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Compiler support',
                    'html' => 'Not every compiler and not every version of the standard library has full C++23. MSVC 14.42 supports <code>std::format </code>, <code>std::expected </code> and <code>std::print </code>. On the platform, C++23 lessons are compiled with the latest standard flag.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Return the result or error via std::expected and format it.',
                'instructions' => '<p>Define the function <code>std::expected&lt;double, std::string&gt; podziel(double a, double b)</code>. For <code>b == 0 </code>, return <code>std::unexpected("dzielenie przez zero")</code>. Load two numbers and print with <code>std::format </code>:</p><pre class="inline-output">wynik: 3.50 </pre><p>or:</p><pre class="inline-output">blad: dzielenie przez zero </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '7 2',
                'starterCode' => '#include <expected>
#include <format>
#include <iostream>
#include <string>

std::expected<double, std::string> podziel(double a, double b) {
    // Return unexpected for b == 0
    return a / b;
}

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    // Output the result or error using std::format

    return 0;
}',
                'hints' => [
                    'Error: <code>return std::unexpected("dzielenie przez zero"); </code>.',
                    'Output: <code>std::cout &lt;&lt; std::format("wynik: {:.2f}\\n", *wynik); </code>.',
                ],
                'solution' => '#include <expected>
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
        std::cout << std::format("wynik: {:.2f}\\n", *wynik);
    } else {
        std::cout << std::format("blad: {}\\n", wynik.error());
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => '7 by 2',
                        'mode' => 'output',
                        'stdin' => '7 2
',
                        'expect' => 'wynik: 3.50',
                    ],
                    [
                        'name' => 'Division by zero',
                        'mode' => 'output',
                        'stdin' => '5 0
',
                        'expect' => 'blad: dzielenie przez zero',
                    ],
                    [
                        'name' => 'Negative result',
                        'mode' => 'output',
                        'stdin' => '-9 4
',
                        'expect' => 'wynik: -2.25',
                    ],
                    [
                        'name' => 'Uses std::format',
                        'mode' => 'source',
                        'pattern' => '~std::format\\s*\\(~',
                        'message' => 'Format the result with std::format.',
                    ],
                    [
                        'name' => 'Uses std::expected',
                        'mode' => 'source',
                        'pattern' => '~std::expected\\s*<\\s*double\\s*,\\s*std::string\\s*>~',
                        'message' => 'The function should return std::expected<double, std::string>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'cpp23-26-przeglad',
            'title' => 'C++23 and C++26 directions',
            'summary' => 'std::print, new standards and what the future will bring.',
            'minutes' => 17,
            'xp' => 35,
            'standard' => 'c++23',
            'objectives' => [
                'Print data via std::print',
                'Distinguish between C++23 (published) and C++26 (in progress)',
                'Know how to check the support of a function in a compiler',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<strong>C++23 </strong> (ISO/IEC 14882:2024) is the most recently published standard. Added, among others, <code>std::expected </code>, <code>std::print </code>, <code>std::mdspan </code>, <code>std::flat_map </code> and improved ranges. <strong>C++26 </strong> is technically complete, but ISO publication is still pending — compilers are implementing it gradually.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'std::print (C++23)',
                    'code' => '#include <print>
#include <string>

int main() {
    std::string imie = "Ala";
    int punkty = 95;

    std::print("{}: {} pkt\\n", imie, punkty);
    std::println("Witaj w CppQuest, {}!", imie);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::print </code> formats and outputs in one call.',
                        '<code>std::println </code> adds a newline character.',
                        'C++26 emphasizes reflection, contracts, memory safety, and parallelism.',
                        'Before using a function, check the compiler support table — standard and implementation are two different things.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'How to choose a standard?',
                    'html' => 'New projects usually start with C++20 or C++23. Legacy code stays on C++11/14 until the toolchain and libraries are updated. Migration should be conscious — not every innovation is worth changing the entire project.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Print summary via std::print.',
                'instructions' => '<p>Load name (no spaces) and number of points. Output two lines using <code>std::print </code> and <code>std::println </code>:</p><pre class="inline-output">Ala: 95 pkt
Wynik: 95/100 </pre><p> Output the second line with <code>std::println </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'Ala 95',
                'starterCode' => '#include <iostream>
#include <print>
#include <string>

int main() {
    std::string imie;
    int punkty;
    // Load data

    // Print summary via std::print and std::println

    return 0;
}',
                'hints' => [
                    'Input read by <code>std::cin </code> — add <code>#include &lt;iostream&gt; </code>.',
                    'First line: <code>std::print("{}: {} pkt\\n", imie, punkty); </code>.',
                ],
                'solution' => '#include <iostream>
#include <print>
#include <string>

int main() {
    std::string imie;
    int punkty;
    std::cin >> imie >> punkty;

    std::print("{}: {} pkt\\n", imie, punkty);
    std::println("Wynik: {}/100", punkty);
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Alas, 95 points',
                        'mode' => 'output',
                        'stdin' => 'Ala 95
',
                        'expect' => 'Ala: 95 pkt
Wynik: 95/100',
                    ],
                    [
                        'name' => 'Tomek, 100 points',
                        'mode' => 'output',
                        'stdin' => 'Tomek 100
',
                        'expect' => 'Tomek: 100 pkt
Wynik: 100/100',
                    ],
                    [
                        'name' => 'Uses std::print',
                        'mode' => 'source',
                        'pattern' => '~std::print\\s*\\(~',
                        'message' => 'Print the first line with std::print.',
                    ],
                    [
                        'name' => 'Uses std::println',
                        'mode' => 'source',
                        'pattern' => '~std::println\\s*\\(~',
                        'message' => 'Print the second line with std::println.',
                    ],
                ],
            ],
        ],
    ],
];
