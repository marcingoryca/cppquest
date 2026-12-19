<?php

declare(strict_types=1);

return [
    'id' => 'szablony',
    'title' => 'Templates',
    'subtitle' => 'Generic code without repetition',
    'description' => 'Write functions and classes that work with many types: from simple function templates to specializations and parameter packs.',
    'outcome' => 'You will create generic functions and containers and understand how the compiler selects types.',
    'level' => 'Advanced',
    'color' => '#facc15',
    'icon' => 'code',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'szablony-funkcji',
            'title' => 'Function templates',
            'summary' => 'template, type deduction and algorithm reuse.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Define a template function with a type parameter',
                'Let the compiler deduce the type of the argument',
                'Avoid duplicating the same logic for different types',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A function template is a recipe for a function. Instead of writing <code>maxInt </code> and <code>maxDouble </code> separately, you define <code>template&lt;typename T&gt; T maks(T a, T b)</code>. The compiler creates a specific version for each type used — with no runtime overhead.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Template function',
                    'code' => '#include <iostream>

template <typename T>
T maks(T a, T b) {
    return a > b ? a : b;
}

int main() {
    std::cout << maks(3, 8) << \'\\n\';        // T = int
    std::cout << maks(2.5, 1.5) << \'\\n\';    // T = double
    std::cout << maks(\'a\', \'z\') << \'\\n\';    // T = char
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>typename T </code> (or <code>class T </code>) is a type parameter, not a specific type.',
                        'Both arguments must be of the same type — <code>maks(3, 2.5)</code> requires explicit <code>maks&lt;double&gt;(3, 2.5)</code>.',
                        'Template code must be visible at the point of use — that\'s why definitions go into headers.',
                        'A template does not exist as a function until it is used with a specific type.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'A template is not a macro',
                    'html' => 'Templates are type-checked by the compiler. The macro only replaces the text and can cause an error in the least expected place. Always prefer <code>constexpr </code> templates or functions.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a maximum template for int and double.',
                'instructions' => '<p>Define template:</p><pre class="inline-output">template &lt;typename T&gt;
T maks(T a, T b); </pre><p>Load two integers and two real numbers. Print:</p><pre class="inline-output">max int: 7
max double: 3.50 </pre><p>Enter the value of <code>double </code> with two decimal places.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3 7 2.5 3.5',
                'starterCode' => '#include <iostream>
#include <iomanip>

// Define template max

int main() {
    int a;
    int b;
    double x;
    double y;
    std::cin >> a >> b >> x >> y;

    // List the maxima

    return 0;
}',
                'hints' => [
                    'The template starts with <code>template &lt;typename T&gt; </code>.',
                    'Call <code>maks(a, b)</code> and <code>maks(x, y)</code> — the type will be deduced by itself.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "max int: " << maks(a, b) << \'\\n\';
    std::cout << "max double: " << std::fixed << std::setprecision(2) << maks(x, y) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Int 7, double 3.5',
                        'mode' => 'output',
                        'stdin' => '3 7 2.5 3.5
',
                        'expect' => 'max int: 7
max double: 3.50',
                    ],
                    [
                        'name' => 'Negative values',
                        'mode' => 'output',
                        'stdin' => '-5 -2 -9.5 -3.5
',
                        'expect' => 'max int: -2
max double: -3.50',
                    ],
                    [
                        'name' => 'Defines a template',
                        'mode' => 'source',
                        'pattern' => '~template\\s*<\\s*typename\\s+T\\s*>\\s*T\\s+maks~',
                        'message' => 'Define template template <typename T> T max(T, T).',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'szablony-klas',
            'title' => 'Class templates',
            'summary' => 'Generic stack, member methods, and type independence.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Define a template class with a type parameter',
                'Use a class with different types',
                'Ensure correct state for push and pop operations',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A class template acts as a recipe for the entire data structure. <code>Stos&lt;int&gt; </code> and <code>Stos&lt;std::string&gt; </code> are two independent classes generated from the same code. In C++11, methods can be defined inside a template, without being separated into files.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Generic stack',
                    'code' => '#include <iostream>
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
        std::cout << liczby.pop() << \' \';
    }
    std::cout << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Stos&lt;int&gt; </code> is the full type name — the parameter is part of the type.',
                        '<code>std::size_t </code> is the standard size type; return it from <code>size()</code>.',
                        'Template methods are only generated when used — an error in an unused method may remain hidden.',
                        'Casting <code>std::runtime_error </code> on an empty stack clearly signals a logic error.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Do not split definitions into .cpp',
                    'html' => 'The compiler must see the entire template body at point of use. If you move the methods to <code>.cpp </code>, the linker will not find the specific instance. Keep templates in headers (<code>.hpp </code>).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement a stack template and list the items in reverse order.',
                'instructions' => '<p>Define a class template <code>Stos&lt;T&gt; </code> with methods <code>push </code>, <code>pop </code>, <code>empty </code> and <code>size </code>. Load <code>n </code> and <code>n </code> integers, push them onto the stack, then pop them off and print:</p><pre class="inline-output">pop: 3
pop: 2
pop: 1
rozmiar: 0 </pre><p>After popping everything, print the stack size.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
1 2 3',
                'starterCode' => '#include <iostream>
#include <vector>

// Complete the Stack class template

template <typename T>
class Stos {
public:
    void push(const T& wartosc) {
        // Add item
    }

    T pop() {
        // Return and remove the last element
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

    // Remove and list items

    return 0;
}',
                'hints' => [
                    'Inside the class, use <code>std::vector&lt;T&gt; dane_; </code>.',
                    '<code>pop()</code> takes <code>dane_.back()</code>, removes with <code>pop_back()</code> and returns the value.',
                ],
                'solution' => '#include <iostream>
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
        std::cout << "pop: " << stos.pop() << \'\\n\';
    }
    std::cout << "rozmiar: " << stos.size() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three elements',
                        'mode' => 'output',
                        'stdin' => '3
1 2 3
',
                        'expect' => 'pop: 3
pop: 2
pop: 1
rozmiar: 0',
                    ],
                    [
                        'name' => 'One item',
                        'mode' => 'output',
                        'stdin' => '1
42
',
                        'expect' => 'pop: 42
rozmiar: 0',
                    ],
                    [
                        'name' => 'Four elements',
                        'mode' => 'output',
                        'stdin' => '4
5 6 7 8
',
                        'expect' => 'pop: 8
pop: 7
pop: 6
pop: 5
rozmiar: 0',
                    ],
                    [
                        'name' => 'Defines a class template',
                        'mode' => 'source',
                        'pattern' => '~template\\s*<\\s*typename\\s+T\\s*>\\s*class\\s+Stos~',
                        'message' => 'Define template template <typename T> class Stack.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'specjalizacja',
            'title' => 'Template specialization',
            'summary' => 'Special versions for selected types.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Define the full specialization of a function template',
                'Provide reasonable default behavior',
                'Understand when specialization is better than type ifs',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Sometimes a general algorithm does not fit a specific type. <strong>Specialization </strong> allows you to provide a separate implementation for a selected type, while maintaining the generic version for the others. The syntax <code>template &lt;&gt; </code> means full specialization — all parameters are fixed.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Type name and specializations',
                    'code' => '#include <iostream>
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
    std::cout << nazwaTypu<int>() << \'\\n\';      // int
    std::cout << nazwaTypu<double>() << \'\\n\';   // double
    std::cout << nazwaTypu<char>() << \'\\n\';     // other
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>template &lt;&gt; </code> precedes full specialization.',
                        'The general version must exist before the specializations.',
                        'Specialization must be visible before first use, otherwise the compiler will choose the generic version.',
                        'Specializations also work for class templates, e.g. <code>std::hash&lt;MojaKlasa&gt; </code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Specialization and overload',
                    'html' => 'For functions, a simple overload is often better — it is simpler and takes part in normal function selection. Function specialization can be surprising because it does not always overcome overload. Use it consciously.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Return the type name for int, double and others.',
                'instructions' => '<p>Define the <code>nazwaTypu&lt;T&gt;()</code> template, which returns <code>inny </code> by default, and full specializations for <code>int </code> (<code>int </code>) and <code>double </code> (<code>double </code>). Load the character: <code>i </code>, <code>d </code> or <code>c </code> and print:</p><pre class="inline-output">typ: int </pre><p>For <code>i </code> use <code>nazwaTypu&lt;int&gt;()</code>, for <code>d </code> — <code>nazwaTypu&lt;double&gt;()</code>, for others — <code>nazwaTypu&lt;char&gt;()</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'i',
                'starterCode' => '#include <iostream>
#include <string>

// Define the Typename template and specializations

int main() {
    char kod;
    std::cin >> kod;

    std::string wynik;
    if (kod == \'i\') {
        // result = TypeName<int>();
    } else if (kod == \'d\') {
        // result = TypeName<double>();
    } else {
        // result = TypeName<char>();
    }

    std::cout << "typ: " << wynik << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Generic version: <code>template &lt;typename T&gt; std::string nazwaTypu() { return "inny"; }</code>.',
                    'Specialization: <code>template &lt;&gt; std::string nazwaTypu&lt;int&gt;() { return "int"; }</code>.',
                ],
                'solution' => '#include <iostream>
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
    if (kod == \'i\') {
        wynik = nazwaTypu<int>();
    } else if (kod == \'d\') {
        wynik = nazwaTypu<double>();
    } else {
        wynik = nazwaTypu<char>();
    }

    std::cout << "typ: " << wynik << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Int type',
                        'mode' => 'output',
                        'stdin' => 'i
',
                        'expect' => 'typ: int',
                    ],
                    [
                        'name' => 'Type double',
                        'mode' => 'output',
                        'stdin' => 'd
',
                        'expect' => 'typ: double',
                    ],
                    [
                        'name' => 'Another type',
                        'mode' => 'output',
                        'stdin' => 'c
',
                        'expect' => 'typ: inny',
                    ],
                    [
                        'name' => 'Defines specialization',
                        'mode' => 'source',
                        'pattern' => '~template\\s*<>\\s*std::string\\s+nazwaTypu\\s*<\\s*int\\s*>~',
                        'message' => 'Add full template <> specialization for int.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'variadic-templates',
            'title' => 'Parameter packages',
            'summary' => 'Variadic templates and summing any number of arguments.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Define a template with a parameter package',
                'Expand package in array initialization',
                'Appreciate the flexibility of generic code',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++11 introduced <strong>variadic templates </strong>: a function can accept any number of arguments of different types. The notation <code>typename... Args </code> is a parameter package, and <code>args... </code> expands it at point of use. In simple cases, you just need to expand the package into an array and sum the elements.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'The sum of any number of arguments',
                    'code' => '#include <iostream>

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
    std::cout << suma(1, 2, 3) << \'\\n\';        // 6
    std::cout << suma(10, 20, 30, 40) << \'\\n\'; // 100
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Args... </code> is a type package; <code>args... </code> is a value bundle.',
                        '<code>{ args... }</code> expands the package to an array initialization list.',
                        'This implementation requires at least one argument — an empty array makes no sense.',
                        'More general solutions use recursion or fold expressions from C++17.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Where does the name variadic come from?',
                    'html' => 'From Latin <em>variadic </em> — "of variable number". In C, there were <code>printf </code> functions with <code>... </code>, but without type checking. Variadic templates are fully typed: the compiler knows the type of each argument.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a template that sums any number of arguments.',
                'instructions' => '<p>Define:</p><pre class="inline-output">template &lt;typename... Args&gt;
int suma(Args... args); </pre><p>Read four integers and print their sum by calling <code>suma(a, b, c, d)</code>:</p><pre class="inline-output">suma: 26 </pre><p>For <code>3 7 2 14 </code> the result is 26. Don\'t use loops in <code>main </code> for summing — the template does all the work.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3 7 2 14',
                'starterCode' => '#include <iostream>

// Define catfish template

int main() {
    int a;
    int b;
    int c;
    int d;
    std::cin >> a >> b >> c >> d;

    // Write the total

    return 0;
}',
                'hints' => [
                    'Expand package to array: <code>int wartosci[] = { args... }; </code>.',
                    'Sum the elements with a range-for loop inside the template.',
                ],
                'solution' => '#include <iostream>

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

    std::cout << "suma: " << suma(a, b, c, d) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Four numbers',
                        'mode' => 'output',
                        'stdin' => '3 7 2 14
',
                        'expect' => 'suma: 26',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '-5 10 0 -2
',
                        'expect' => 'suma: 3',
                    ],
                    [
                        'name' => 'Defines a parameter package',
                        'mode' => 'source',
                        'pattern' => '~template\\s*<\\s*typename\\s*\\.\\.\\.\\s*Args\\s*>~',
                        'message' => 'Use parameter package: template <typename... Args>.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
