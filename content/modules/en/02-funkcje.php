<?php

declare(strict_types=1);

return [
    'id' => 'funkcje',
    'title' => 'Functions and structures',
    'subtitle' => 'Subroutines, references and custom types',
    'description' => 'Learn to break your program into functions, pass data by reference, and model concepts using structures and enumerations.',
    'outcome' => 'You will write functions with parameters and return values, use references to return multiple results, and define your own data types.',
    'level' => 'Beginner',
    'color' => '#38bdf8',
    'icon' => 'function',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'funkcje-podstawy',
            'title' => 'Functions and return value',
            'summary' => 'Declaration, arguments, returning a result and function overloading.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Define a function with parameters and return type',
                'Understand the scope of local variables',
                'Use helper functions instead of copying code',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A function is a named piece of code that can be called multiple times. In C++, each function has a <strong>return type </strong>, a name, and a parameter list. The compiler checks that you pass the correct types and that the function returns the value as declared.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Function with parameter and result',
                    'code' => '#include <iostream>

long long silnia(int n) {
    long long wynik = 1;
    for (int i = 2; i <= n; ++i) {
        wynik *= i;
    }
    return wynik;
}

int main() {
    std::cout << silnia(5) << \'\\n\';   // 120
    std::cout << silnia(0) << \'\\n\';   // 1
    return 0;
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>long long </code> is a 64-bit integer — the factorial increases very quickly.',
                        '<code>silnia(5)</code> passes the <code>5 </code> argument to the <code>n </code> parameter. The parameter is a copy of the argument.',
                        '<code>return wynik; </code> terminates the function and returns the value at the point of call.',
                        'Variables declared in the function are local — <code>wynik </code> does not exist in <code>main </code>.',
                    ],
                ],
                [
                    'type' => 'p',
                    'html' => 'Functions can be <strong>overloaded </strong>: several functions with the same name but different parameters. The compiler chooses the correct version based on the argument types. This is not the same as operator overloading — here you are simply providing several variants of the same operation.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Declaration before use',
                    'html' => 'The function must be known to the compiler before it is called. If the definition is later, add the prototype: <code>long long silnia(int n); </code>. In small programs, it is enough to define a function before <code>main </code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a factorial function and calculate the factorial of the loaded number.',
                'instructions' => '<p>Define a function <code>long long silnia(int n)</code> that returns <code>n! </code> (assume <code>0! = 1 </code>). In <code>main </code>, load the integer <code>n </code> (0 ≤ n ≤ 20) and write:</p><pre class="inline-output">silnia: 120 </pre><p>Calculate the value in the function, not in <code>main </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5',
                'starterCode' => '#include <iostream>

// Define the factorial function here

int main() {
    int n;
    std::cin >> n;

    // Print the result

    return 0;
}',
                'hints' => [
                    'Start with <code>long long wynik = 1; </code> and loop multiply from 2 to <code>n </code>.',
                    'For <code>n = 0 </code> the loop will not execute even once — the result will remain 1.',
                ],
                'solution' => '#include <iostream>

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
    std::cout << "silnia: " << silnia(n) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'n = 5',
                        'mode' => 'output',
                        'stdin' => '5
',
                        'expect' => 'silnia: 120',
                    ],
                    [
                        'name' => 'n = 0',
                        'mode' => 'output',
                        'stdin' => '0
',
                        'expect' => 'silnia: 1',
                    ],
                    [
                        'name' => 'n = 12',
                        'mode' => 'output',
                        'stdin' => '12
',
                        'expect' => 'silnia: 479001600',
                    ],
                    [
                        'name' => 'Defines the factorial function',
                        'mode' => 'source',
                        'pattern' => '~long\\s+long\\s+silnia\\s*\\(\\s*int\\b~',
                        'message' => 'Define the function long long factorial(int n).',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'referencje-parametry',
            'title' => 'References in parameters',
            'summary' => 'Passing by value, by reference, and by const reference.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Distinguish between passing by value and passing by reference',
                'Return multiple results by reference parameters',
                'Use const reference for large objects',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'By default, the argument is copied <strong>in </strong> to the parameter. Changing the parameter does not affect the variable at the point of call. The reference (<code>int&amp; </code>) is an alias for an existing variable — the function can modify it. <code>const int&amp; </code> gives copy-free access but no write access.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Three ways to forward',
                    'code' => '#include <iostream>
#include <string>

void przezWartosc(int x) {
    x = 100;               // only changes the copy
}

void przezReferencje(int& x) {
    x = 100;               // changes the original
}

void bezKopii(const std::string& tekst) {
    std::cout << tekst.size() << \'\\n\';   // just reads
}

int main() {
    int a = 1;
    przezWartosc(a);
    std::cout << a << \'\\n\';   // 1

    przezReferencje(a);
    std::cout << a << \'\\n\';   // 100

    bezKopii("CppQuest");
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The <code>int&amp; x </code> parameter must be given a variable, not a literal: <code>przezReferencje(5)</code> will not compile.',
                        '<code>const std::string&amp; </code> avoids copying long text and ensures that the function does not change it.',
                        'References are safer than pointers: they cannot be empty.',
                        'In C++11, the rvalue reference (<code>T&amp;&amp; </code>) supports moving — we\'ll discuss it later.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Do not return a reference to a local variable',
                    'html' => 'A local variable disappears when the function ends. Returning a reference or pointer to it uses freed memory. Return by value or pass the resulting object by reference.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a division function that returns the quotient and remainder by reference.',
                'instructions' => '<p>Define the function:</p><pre class="inline-output">void podziel(int a, int b, int&amp; iloraz, int&amp; reszta); </pre><p>In <code>main </code>, load two integers (b ≠ 0), call the function and print:</p><pre class="inline-output">iloraz: 3
reszta: 1 </pre><p>For <code>a = 7 </code>, <code>b = 2 </code> the result is a quotient of 3 and a remainder of 1. Also handle negative numbers according to the operation of the <code>/</code> and <code>%</code> operators in C++.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '7 2',
                'starterCode' => '#include <iostream>

// Define divide function

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    int iloraz = 0;
    int reszta = 0;

    // Call the function and print the result

    return 0;
}',
                'hints' => [
                    'In the function, assign <code>iloraz = a / b; </code> and <code>reszta = a % b; </code>.',
                    'Result parameters must be references: <code>int&amp; iloraz, int&amp; reszta </code>.',
                ],
                'solution' => '#include <iostream>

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

    std::cout << "iloraz: " << iloraz << \'\\n\';
    std::cout << "reszta: " << reszta << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => '7 by 2',
                        'mode' => 'output',
                        'stdin' => '7 2
',
                        'expect' => 'iloraz: 3
reszta: 1',
                    ],
                    [
                        'name' => '20 by 6',
                        'mode' => 'output',
                        'stdin' => '20 6
',
                        'expect' => 'iloraz: 3
reszta: 2',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '-7 2
',
                        'expect' => 'iloraz: -3
reszta: -1',
                    ],
                    [
                        'name' => 'Uses references to results',
                        'mode' => 'source',
                        'pattern' => '~void\\s+podziel\\s*\\([^)]*int\\s*&\\s*iloraz[^)]*int\\s*&\\s*reszta~',
                        'message' => 'The quotient and remainder parameters must be references (int&).',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'struktury',
            'title' => 'Data structures',
            'summary' => 'Custom types, field lists and collections of structures.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Define a structure with several fields',
                'Create structure objects and fill in fields',
                'Process a collection of structures in a loop',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A structure groups several values into one type. Instead of keeping <code>imie </code>, <code>punkty </code> and <code>klasa </code> separate, you create <code>struct Uczen </code> with these fields. The code becomes more readable and data from one object travels together.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Structure and collection',
                    'code' => '#include <iostream>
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
        std::cout << uczen.imie << ": " << uczen.punkty << \'\\n\';
        suma += uczen.punkty;
    }

    double srednia = static_cast<double>(suma) / klasa.size();
    std::cout << "srednia: " << srednia << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Uczen{"Ala", 82}</code> is an aggregate initialization — values go to fields in the order they are declared.',
                        'You can access the field with a dot: <code>uczen.imie </code>.',
                        '<code>const auto&amp; </code> in a loop avoids copying and blocks modification.',
                        '<code>static_cast&lt;double&gt;(suma)</code> is necessary — otherwise the division would be complete.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'struct or class?',
                    'html' => 'In C++, <code>struct </code> and <code>class </code> differ in default access: in the structure, the fields are public, in the class, they are private. For simple data bags use <code>struct </code>; classes with logic and invariants will benefit from encapsulation.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the average score and indicate the best student.',
                'instructions' => '<p>Define the structure <code>Uczen </code> with the fields <code>std::string imie </code> and <code>int punkty </code>. Load <code>n </code> and then <code>n </code> lines in the format <code>imie punkty </code>. Print:</p><pre class="inline-output">srednia: 73.33
najlepszy: Marta </pre><p>Enter the average with an accuracy of two decimal places. If there is a tie, choose the student who appeared first. Create <code>n ≥ 1 </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
Ala 82
Tomek 47
Marta 91',
                'starterCode' => '#include <iostream>
#include <iomanip>
#include <string>
#include <vector>

// Define the Student structure

int main() {
    int n;
    std::cin >> n;

    // Load n students

    // List the average and the best

    return 0;
}',
                'hints' => [
                    'Loop in: <code>std::cin &gt;&gt; imie &gt;&gt; punkty; </code>, then add <code>Uczen{imie, punkty}</code> to the vector.',
                    'Determine the best one by comparing <code>punkty &gt; </code> (not <code>&gt;=</code>) so that in the event of a tie the first one remains.',
                    'Average: <code>static_cast&lt;double&gt;(suma) / n </code> and <code>std::fixed &lt;&lt; std::setprecision(2)</code>.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "srednia: " << std::fixed << std::setprecision(2) << srednia << \'\\n\';
    std::cout << "najlepszy: " << najlepszy.imie << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three students',
                        'mode' => 'output',
                        'stdin' => '3
Ala 82
Tomek 47
Marta 91
',
                        'expect' => 'srednia: 73.33
najlepszy: Marta',
                    ],
                    [
                        'name' => 'Remis — wygrywa pierwszy',
                        'mode' => 'output',
                        'stdin' => '3
Ola 70
Jan 70
Ewa 60
',
                        'expect' => 'srednia: 66.67
najlepszy: Ola',
                    ],
                    [
                        'name' => 'One student',
                        'mode' => 'output',
                        'stdin' => '1
Kuba 100
',
                        'expect' => 'srednia: 100.00
najlepszy: Kuba',
                    ],
                    [
                        'name' => 'Defines the Student structure',
                        'mode' => 'source',
                        'pattern' => '~struct\\s+Uczen\\s*\\{~',
                        'message' => 'Define the Student structure.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'enum-stale',
            'title' => 'Enumerated and constant types',
            'summary' => 'enum class, const and constexpr in practice.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Define the enum class enumeration type',
                'Use constexpr for math constants',
                'Control logic via switch on enumeration',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>enum class </code> creates a separate type with a limited set of values. Unlike the old <code>enum </code>, values do not "leak" into the surrounding range and do not mix with numbers. It is a safer tool for describing conditions, types and variants.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'enum class and constexpr',
                    'code' => '#include <iostream>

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
    std::cout << pole(Figura::Kolo, 2.0, 0.0) << \'\\n\';
    std::cout << pole(Figura::Prostokat, 3.0, 4.0) << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'You write enumeration values with the qualifier: <code>Figura::Kolo </code>.',
                        '<code>constexpr </code> denotes a value known at compile time — can be used in array sizes and static calculations.',
                        '<code>switch </code> to <code>enum class </code> is exhaustive — the compiler will warn you if you omit a variant.',
                        '<code>const </code> is sufficient for values known only while the program is running.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t cast calculations unnecessarily',
                    'html' => '<code>enum class </code> values do not automatically convert to <code>int </code>. This is intentional — accidentally comparing a calculation with a number is most often a mistake. When you really need a number, use explicit <code>static_cast&lt;int&gt; </code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the area of the figure based on the type code and dimensions.',
                'instructions' => '<p>Define <code>enum class Figura { Kolo, Kwadrat, Prostokat }; </code> and the constant <code>constexpr double PI </code>. Load the code type (<code>k </code>, <code>q </code>, <code>p </code>) and two real numbers <code>a </code> and <code>b </code>. Print the field with two decimal places:</p><pre class="inline-output">pole: 12.57 </pre><p>For a circle use <code>a </code> as the radius, for a square use <code>a </code> as the side, for a rectangle use <code>a </code> and <code>b </code>. For unknown code, type <code>blad </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'k 2 0',
                'starterCode' => '#include <iostream>
#include <iomanip>

enum class Figura {
    Kolo,
    Kwadrat,
    Prostokat
};

constexpr double PI = 3.14159265358979323846;

double pole(Figura figura, double a, double b) {
    // Complete the calculations
    return 0.0;
}

int main() {
    char kod;
    double a;
    double b;
    std::cin >> kod >> a >> b;

    if (kod == \'k\') {
        // Find the area of the circle
    } else if (kod == \'q\') {
        // Find the area of the square
    } else if (kod == \'p\') {
        // Find the area of the rectangle
    } else {
        std::cout << "blad\\n";
    }

    return 0;
}',
                'hints' => [
                    'In <code>switch </code>, return <code>PI * a * a </code> for a circle, <code>a * a </code> for a square, and <code>a * b </code> for a rectangle.',
                    'Enable <code>std::fixed &lt;&lt; std::setprecision(2)</code> before writing.',
                ],
                'solution' => '#include <iostream>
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

    if (kod == \'k\') {
        std::cout << "pole: " << pole(Figura::Kolo, a, b) << \'\\n\';
    } else if (kod == \'q\') {
        std::cout << "pole: " << pole(Figura::Kwadrat, a, b) << \'\\n\';
    } else if (kod == \'p\') {
        std::cout << "pole: " << pole(Figura::Prostokat, a, b) << \'\\n\';
    } else {
        std::cout << "blad\\n";
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => 'A circle with radius 2',
                        'mode' => 'output',
                        'stdin' => 'k 2 0
',
                        'expect' => 'pole: 12.57',
                    ],
                    [
                        'name' => 'A square with side 3',
                        'mode' => 'output',
                        'stdin' => 'q 3 0
',
                        'expect' => 'pole: 9.00',
                    ],
                    [
                        'name' => '3 × 4 rectangle',
                        'mode' => 'output',
                        'stdin' => 'p 3 4
',
                        'expect' => 'pole: 12.00',
                    ],
                    [
                        'name' => 'Unknown code',
                        'mode' => 'output',
                        'stdin' => 'x 1 1
',
                        'expect' => 'blad',
                    ],
                    [
                        'name' => 'Uses enum class',
                        'mode' => 'source',
                        'pattern' => '~enum\\s+class\\s+Figura~',
                        'message' => 'Define the type of the enum class Figure.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
