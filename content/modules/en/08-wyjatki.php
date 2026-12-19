<?php

declare(strict_types=1);

return [
    'id' => 'wyjatki',
    'title' => 'Exceptions, RAII and files',
    'subtitle' => 'Error handling and resources',
    'description' => 'Throw and catch exceptions, design RAII classes, and write and read data from files.',
    'outcome' => 'You will write error-tolerant code that frees up resources even when something goes wrong.',
    'level' => 'Advanced',
    'color' => '#f87171',
    'icon' => 'shield',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'wyjatki-podstawy',
            'title' => 'Exceptions',
            'summary' => 'throw, try and catch — errors without interrupting the program.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Throw an exception on an incorrect condition',
                'Catch the exception and print a message',
                'Understand why exceptions are better than error codes',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The exception interrupts normal control flow and looks for the closest matching <code>catch </code>. This allows the function to report an error that it cannot fix, and the layer above decides what to do. There is no need to check the return code after each call.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Division with error control',
                    'code' => '#include <iostream>
#include <stdexcept>

double podziel(double a, double b) {
    if (b == 0.0) {
        throw std::runtime_error("dzielenie przez zero");
    }
    return a / b;
}

int main() {
    try {
        std::cout << podziel(10, 2) << \'\\n\';
        std::cout << podziel(5, 0) << \'\\n\';   // here is an exception
        std::cout << "ten tekst się nie wypisze\\n";
    } catch (const std::exception& e) {
        std::cout << "blad: " << e.what() << \'\\n\';
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>throw </code> immediately leaves the function — the code after it will not execute.',
                        '<code>catch (const std::exception&amp; e)</code> catches all standard exceptions by reference.',
                        '<code>e.what()</code> returns a description of the error.',
                        'An exception should not be used to simply control a loop — that\'s what conditions are for.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t grab everything for no reason',
                    'html' => '<code>catch (...)</code> catches literally everything, including programmer errors and out of memory. Grab the specific types you can handle and let the rest propagate higher.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Handle division by zero exception.',
                'instructions' => '<p>Write a function <code>double podziel(double a, double b)</code> that throws <code>std::runtime_error </code> with the message <code>dzielenie przez zero </code> when <code>b == 0 </code>. Load two numbers and print the result with two decimal places or an error message:</p><pre class="inline-output">wynik: 3.50 </pre><p>For division by zero:</p><pre class="inline-output">blad: dzielenie przez zero </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '7 2',
                'starterCode' => '#include <iostream>
#include <iomanip>
#include <stdexcept>

// Define divide function

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    try {
        // Call divide and print the result
    } catch (const std::exception& e) {
        std::cout << "blad: " << e.what() << \'\\n\';
    }

    return 0;
}',
                'hints' => [
                    'In function: <code>if (b == 0.0) throw std::runtime_error("dzielenie przez zero"); </code>.',
                    'In <code>try </code>, print <code>"wynik: " &lt;&lt; std::fixed &lt;&lt; std::setprecision(2) &lt;&lt; podziel(a, b)</code>.',
                ],
                'solution' => '#include <iostream>
#include <iomanip>
#include <stdexcept>

double podziel(double a, double b) {
    if (b == 0.0) {
        throw std::runtime_error("dzielenie przez zero");
    }
    return a / b;
}

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    try {
        std::cout << "wynik: " << std::fixed << std::setprecision(2)
                  << podziel(a, b) << \'\\n\';
    } catch (const std::exception& e) {
        std::cout << "blad: " << e.what() << \'\\n\';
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
                        'name' => 'Throws an exception',
                        'mode' => 'source',
                        'pattern' => '~throw\\s+std::runtime_error~',
                        'message' => 'Use throw std::runtime_error when dividing by zero.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'raii',
            'title' => 'RAII and freeing resources',
            'summary' => 'Destructor as a cleanup guarantee — also in the case of exceptions.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Bind a resource to the lifetime of an object',
                'Observe the order of constructors and destructors',
                'Understand why RAII works during stack flipping',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'RAII (<em>Resource Acquisition Is Initialization </em>) is the most important idiom in C++: you acquire a resource in the constructor and release it in the destructor. When an object goes out of scope — either normally or by exception — the destructor executes automatically. There is no "forgotten" <code>close </code> or <code>delete </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'A resource that cleans itself',
                    'code' => '#include <iostream>
#include <stdexcept>

class Zasob {
public:
    Zasob() : id_(++licznik_) {
        std::cout << "otwarto: " << id_ << \'\\n\';
    }

    ~Zasob() {
        std::cout << "zamknieto: " << id_ << \'\\n\';
    }

private:
    int id_;
    static int licznik_;
};

int Zasob::licznik_ = 0;

void praca(bool blad) {
    Zasob pierwszy;
    Zasob drugi;
    if (blad) {
        throw std::runtime_error("awaria");
    }
    std::cout << "praca zakonczona\\n";
}

int main() {
    try {
        praca(true);
    } catch (const std::exception&) {
        std::cout << "przechwycono blad\\n";
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Destructors execute in the reverse order of constructors.',
                        'During an exception, the compiler "expands the stack" and calls local object destructors.',
                        'Therefore, <code>std::unique_ptr </code> and <code>std::lock_guard </code> do not require manual release.',
                        'The RAII class should not throw exceptions in the destructor — this leads to immediate program termination.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'A resource is not just memory',
                    'html' => 'RAII includes files, sockets, mutex locks, system handles, and database connections. Every resource that needs to be released deserves a small wrapper class with a destructor.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Show that destructors also work during exceptions.',
                'instructions' => '<p>Define a class <code>Zasob </code> that prints <code>utworzono: ID </code> in the constructor and <code>zwolniono: ID </code> in the destructor (ID from 1, common static counter). The <code>przetworz(int n)</code> function creates two resources, and for <code>n &lt; 0 </code> it throws <code>std::runtime_error </code>; otherwise it prints <code>przetworzono: n </code>. In <code>main </code> catch the exception and print <code>blad </code>.</p><p>For <code>n = 5 </code> the expected result is:</p><pre class="inline-output">utworzono: 1
utworzono: 2
przetworzono: 5
zwolniono: 2
zwolniono: 1 </pre><p>For <code>n = -1 </code> instead <code>przetworzono </code> <code>blad </code> will appear, but both destructors still need to execute.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5',
                'starterCode' => '#include <iostream>
#include <stdexcept>

class Zasob {
public:
    Zasob() {
        // Print creation
    }

    ~Zasob() {
        // List the exemption
    }

private:
    static int licznik_;
};

int Zasob::licznik_ = 0;

void przetworz(int n) {
    Zasob pierwszy;
    Zasob drugi;

    if (n < 0) {
        throw std::runtime_error("ujemna wartosc");
    }

    std::cout << "przetworzono: " << n << \'\\n\';
}

int main() {
    int n;
    std::cin >> n;

    try {
        przetworz(n);
    } catch (const std::exception&) {
        std::cout << "blad\\n";
    }

    return 0;
}',
                'hints' => [
                    'Add the <code>int id_</code> field and initialize it in the constructor: <code>id_(++licznik_)</code>.',
                    'In the destructor, write <code>"zwolniono: " &lt;&lt; id_</code>.',
                ],
                'solution' => '#include <iostream>
#include <stdexcept>

class Zasob {
public:
    Zasob() : id_(++licznik_) {
        std::cout << "utworzono: " << id_ << \'\\n\';
    }

    ~Zasob() {
        std::cout << "zwolniono: " << id_ << \'\\n\';
    }

private:
    int id_;
    static int licznik_;
};

int Zasob::licznik_ = 0;

void przetworz(int n) {
    Zasob pierwszy;
    Zasob drugi;

    if (n < 0) {
        throw std::runtime_error("ujemna wartosc");
    }

    std::cout << "przetworzono: " << n << \'\\n\';
}

int main() {
    int n;
    std::cin >> n;

    try {
        przetworz(n);
    } catch (const std::exception&) {
        std::cout << "blad\\n";
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Correct processing',
                        'mode' => 'output',
                        'stdin' => '5
',
                        'expect' => 'utworzono: 1
utworzono: 2
przetworzono: 5
zwolniono: 2
zwolniono: 1',
                    ],
                    [
                        'name' => 'Exception frees resources',
                        'mode' => 'output',
                        'stdin' => '-1
',
                        'expect' => 'utworzono: 1
utworzono: 2
zwolniono: 2
zwolniono: 1
blad',
                    ],
                    [
                        'name' => 'Zero is correct',
                        'mode' => 'output',
                        'stdin' => '0
',
                        'expect' => 'utworzono: 1
utworzono: 2
przetworzono: 0
zwolniono: 2
zwolniono: 1',
                    ],
                    [
                        'name' => 'Has a destructor',
                        'mode' => 'source',
                        'pattern' => '~Zasob\\s*\\(\\s*\\)\\s*\\{~',
                        'message' => 'Define the ~Resource() destructor.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'pliki',
            'title' => 'Files',
            'summary' => 'ofstream, ifstream, and persistent data storage.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Write data to file via std::ofstream',
                'Read data via std::ifstream',
                'Check if the file opened correctly',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::ofstream </code> is for writing and <code>std::ifstream </code> is for reading. Both behave like streams: they use <code>&lt;&lt; </code> and <code>&gt;&gt; </code>. When finished, the stream closes automatically in the destructor — another example of RAII.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Writing and reading',
                    'code' => '#include <fstream>
#include <iostream>

int main() {
    {
        std::ofstream plik("dane.txt");
        plik << 10 << \'\\n\' << 20 << \'\\n\' << 30 << \'\\n\';
    }

    std::ifstream plik("dane.txt");
    if (!plik) {
        std::cerr << "nie mozna otworzyc pliku\\n";
        return 1;
    }

    int suma = 0;
    int wartosc;
    while (plik >> wartosc) {
        suma += wartosc;
    }

    std::cout << "suma: " << suma << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The <code>std::ofstream("nazwa")</code> constructor opens the file for writing and truncates its contents.',
                        'Check the stream with <code>if (!plik)</code> — the file may not exist or lack permissions.',
                        '<code>plik.close()</code> will be called automatically; an explicit shutdown can be useful before reopening.',
                        'Save numerical data with a separator (space or new line) so that reading separates them clearly.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Relative path',
                    'html' => 'The relative path is counted from the process\'s working directory. On the platform, the program runs in a separate temporary directory, so the <code>dane.txt </code> file will be created there and will not affect the project files.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Save the numbers to a file, read them and calculate the sum.',
                'instructions' => '<p>Load <code>n </code> and <code>n </code> integers. Save them to the file <code>liczby.txt </code> (one per line), then open the file for reading and calculate the sum. Output:</p><pre class="inline-output">zapisano: 3
suma: 42 </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '3
10 25 7',
                'starterCode' => '#include <fstream>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    // Save the numbers to the file numbers.txt

    // Read the file and calculate the sum

    return 0;
}',
                'hints' => [
                    'Notation: <code>std::ofstream zapis("liczby.txt"); </code>, then <code>zapis &lt;&lt; wartosc &lt;&lt; \'\\n\'; </code>.',
                    'Reading: <code>std::ifstream odczyt("liczby.txt"); </code> and loop <code>while (odczyt &gt;&gt; wartosc)</code>.',
                ],
                'solution' => '#include <fstream>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    {
        std::ofstream zapis("liczby.txt");
        for (int i = 0; i < n; ++i) {
            int wartosc;
            std::cin >> wartosc;
            zapis << wartosc << \'\\n\';
        }
    }

    std::ifstream odczyt("liczby.txt");
    if (!odczyt) {
        std::cout << "blad: nie mozna otworzyc pliku\\n";
        return 1;
    }

    int suma = 0;
    int wartosc;
    while (odczyt >> wartosc) {
        suma += wartosc;
    }

    std::cout << "zapisano: " << n << \'\\n\';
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
                        'expect' => 'zapisano: 3
suma: 42',
                    ],
                    [
                        'name' => 'One number',
                        'mode' => 'output',
                        'stdin' => '1
-6
',
                        'expect' => 'zapisano: 1
suma: -6',
                    ],
                    [
                        'name' => 'Five numbers',
                        'mode' => 'output',
                        'stdin' => '5
1 2 3 4 5
',
                        'expect' => 'zapisano: 5
suma: 15',
                    ],
                    [
                        'name' => 'Uses ofstream and ifstream',
                        'mode' => 'source',
                        'pattern' => '~std::ofstream[\\s\\S]*?std::ifstream~',
                        'message' => 'Write data via std::ofstream and read via std::ifstream.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'wlasne-wyjatki',
            'title' => 'Custom exceptions',
            'summary' => 'Exception class, validation and readable messages.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Define your own exception type',
                'Inherit from std::runtime_error',
                'Capture a specific type instead of everything',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A custom exception names the problem and catches exactly that type of error. The easiest way is to inherit from <code>std::runtime_error </code> — you get a constructor with the message and <code>what()</code>. This type can be caught separately without disturbing the handling of other errors.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Domain exception',
                    'code' => '#include <iostream>
#include <stdexcept>
#include <string>

class BladWieku : public std::runtime_error {
public:
    explicit BladWieku(const std::string& opis)
        : std::runtime_error(opis) {}
};

int sprawdzWiek(int wiek) {
    if (wiek < 0 || wiek > 130) {
        throw BladWieku("wiek poza zakresem");
    }
    return wiek;
}

int main() {
    try {
        std::cout << sprawdzWiek(200) << \'\\n\';
    } catch (const BladWieku& e) {
        std::cout << "blad wieku: " << e.what() << \'\\n\';
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>explicit </code> prevents a string from being accidentally converted to an exception.',
                        'Inheritance from <code>std::runtime_error </code> gives compatibility with <code>catch (const std::exception&amp;)</code>.',
                        '<code>catch (const BladWieku&amp;)</code> will only catch this type — other exceptions will follow.',
                        'The exception name should describe the problem, not where it occurred.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Exception and error code',
                    'html' => 'Exceptions are great for special situations: missing file, invalid data, invariant violation. If the error is part of normal flow (e.g. end of data), return <code>bool </code> or use <code>std::optional </code> in newer standards.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Define the BladWieku exception and validate the data.',
                'instructions' => '<p>Define a class <code>BladWieku </code> that inherits from <code>std::runtime_error </code>. The <code>sprawdz(int wiek)</code> function throws this exception with <code>wiek poza zakresem </code> when the age is negative or greater than 130. Load the age and print:</p><pre class="inline-output">wiek: 25 </pre><p>or:</p><pre class="inline-output">blad: wiek poza zakresem </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '25',
                'starterCode' => '#include <iostream>
#include <stdexcept>
#include <string>

// Complete the BladWieku class

class BladWieku : public std::runtime_error {
public:
    explicit BladWieku(const std::string& opis)
        : std::runtime_error(opis) {}
};

int sprawdz(int wiek) {
    // Report an error for incorrect age
    return wiek;
}

int main() {
    int wiek;
    std::cin >> wiek;

    try {
        std::cout << "wiek: " << sprawdz(wiek) << \'\\n\';
    } catch (const BladWieku& e) {
        std::cout << "blad: " << e.what() << \'\\n\';
    }

    return 0;
}',
                'hints' => [
                    'Class: <code>class BladWieku : public std::runtime_error { public: explicit BladWieku(const std::string& opis) : std::runtime_error(opis) {} }; </code>.',
                    'In function: <code>if (wiek &lt; 0 || wiek &gt; 130) throw BladWieku("wiek poza zakresem"); </code>.',
                ],
                'solution' => '#include <iostream>
#include <stdexcept>
#include <string>

class BladWieku : public std::runtime_error {
public:
    explicit BladWieku(const std::string& opis)
        : std::runtime_error(opis) {}
};

int sprawdz(int wiek) {
    if (wiek < 0 || wiek > 130) {
        throw BladWieku("wiek poza zakresem");
    }
    return wiek;
}

int main() {
    int wiek;
    std::cin >> wiek;

    try {
        std::cout << "wiek: " << sprawdz(wiek) << \'\\n\';
    } catch (const BladWieku& e) {
        std::cout << "blad: " << e.what() << \'\\n\';
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Correct age',
                        'mode' => 'output',
                        'stdin' => '25
',
                        'expect' => 'wiek: 25',
                    ],
                    [
                        'name' => 'Negative age',
                        'mode' => 'output',
                        'stdin' => '-1
',
                        'expect' => 'blad: wiek poza zakresem',
                    ],
                    [
                        'name' => 'Age over 130',
                        'mode' => 'output',
                        'stdin' => '200
',
                        'expect' => 'blad: wiek poza zakresem',
                    ],
                    [
                        'name' => 'Inherits from runtime_error',
                        'mode' => 'source',
                        'pattern' => '~class\\s+BladWieku\\s*:\\s*public\\s+std::runtime_error~',
                        'message' => 'BladWieku is supposed to inherit from std::runtime_error.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
