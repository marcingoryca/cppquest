<?php

declare(strict_types=1);

return [
    'id' => 'start',
    'title' => 'Start with C++',
    'subtitle' => 'Compilation, types, input and first logic',
    'description' => 'Write your first program, understand the compilation model, master types and operators, then make decisions and write loops.',
    'outcome' => 'You will compile and run your own program, load data and build simple logic.',
    'level' => 'Beginner',
    'color' => '#60a5fa',
    'icon' => 'rocket',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'hello-cpp',
            'title' => 'The first C++ program',
            'summary' => 'How compilation works, what main is and how to write text to the screen.',
            'minutes' => 10,
            'xp' => 20,
            'objectives' => [
                'Understand the difference between source code and executable program',
                'Write the correct main function',
                'Output text via std::cout and end lines',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'C++ is a <strong>compiled </strong> language. The source file <code>.cpp </code> is not executed directly — the compiler translates it into machine instructions and creates an executable file. Thanks to this, the program runs quickly and most type errors are caught before launch.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Minimal program',
                    'code' => '#include <iostream>

int main() {
    std::cout << "Witaj w CppQuest!" << std::endl;
    return 0;
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>#include &lt;iostream&gt; </code> includes declarations of input and output streams.',
                        '<code>int main()</code> is the entry point of the program — where execution begins.',
                        '<code>std::cout </code> is the standard output stream; the <code>&lt;&lt; </code> operator sends data to it.',
                        '<code>std::endl </code> terminates the line and flushes the buffer. The usual <code>\\n </code> also ends the line, but does not force the buffer to be flushed.',
                        '<code>return 0; </code> means that the program has ended successfully.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Compilation in practice',
                    'html' => 'On the platform, the code compiles automatically after clicking <strong>Compile and Test </strong>. Locally, just <code>g++ -std=c++11 main.cpp -o program </code> and then run <code>./program </code> (Windows: <code>program.exe </code>).',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'The semicolon matters',
                    'html' => 'Each statement ends with a semicolon. The compiler will indicate a line with an error, but sometimes the real cause is in the previous line — for example, a missing semicolon after the declaration.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Please specify: Welcome to CppQuest!',
                'instructions' => '<p>Complete the program to print exactly one line:</p><pre class="inline-output">Witaj w CppQuest! </pre><p>Use <code>std::cout </code> and do not add extra characters or blank lines.</p>',
                'filename' => 'main.cpp',
                'starterCode' => '#include <iostream>

int main() {
    // Write your greeting here

    return 0;
}',
                'hints' => [
                    'Place the text in quotation marks and pass it to <code>std::cout </code> with the <code>&lt;&lt; </code> operator.',
                    'End the line with <code>std::endl </code> or <code>"\\n"</code>.',
                ],
                'solution' => '#include <iostream>

int main() {
    std::cout << "Witaj w CppQuest!" << std::endl;
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'He spells out the greeting carefully',
                        'mode' => 'output',
                        'expect' => 'Witaj w CppQuest!',
                    ],
                    [
                        'name' => 'Uses std::cout',
                        'mode' => 'source',
                        'pattern' => '~std::cout\\s*<<~',
                        'message' => 'The question is about using std::cout.',
                    ],
                    [
                        'name' => 'Joins iostream',
                        'mode' => 'source',
                        'pattern' => '~#include\\s*<iostream>~',
                        'message' => 'The <iostream> header is missing.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'typy-zmienne',
            'title' => 'Types and variables',
            'summary' => 'Static typing, int, double, char, bool and number formatting.',
            'minutes' => 13,
            'xp' => 25,
            'objectives' => [
                'Declare variables with an explicit type',
                'Distinguish between integers and floating point numbers',
                'Format the result with std::fixed and std::setprecision',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'In C++, the type of a variable is hard-coded to the compiler. This is not a limitation, but a safeguard: you will not accidentally assign text to a number or confuse units without conscious conversion.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic types',
                    'code' => '#include <iostream>
#include <string>

int main() {
    int wiek = 25;             // integer
    double cena = 19.99;       // floating point number
    char ocena = \'A\';          // single character
    bool aktywny = true;       // true / false
    std::string imie = "Ala";  // text (standard library)

    std::cout << wiek << \'\\n\';
    std::cout << cena << \'\\n\';
    std::cout << ocena << \'\\n\';
    std::cout << std::boolalpha << aktywny << \'\\n\';
    std::cout << imie << \'\\n\';
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'Floating-point numbers output with limited precision by default. To obtain a fixed format, use <code>std::fixed </code> and <code>std::setprecision(2)</code> from the <code>&lt;iomanip&gt; </code> header. Stream settings persist until you change them — you don\'t have to repeat them every time you check out.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Division of integers',
                    'html' => '<code>5 / 2 </code> for integral types gives <code>2 </code>, not <code>2.5 </code>. If you want the fractional part, at least one operand must be of type <code>double </code>: <code>5.0 / 2 </code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Load in an integer and a real number, then print them and their sum.',
                'instructions' => '<p>The program loads two values: <code>int a </code> and <code>double b </code>. Write exactly three lines:</p><pre class="inline-output">a = 3
b = 4.50
suma = 7.50 </pre><p>The numbers <code>b </code> and <code>suma </code> should always have two decimal places. Do not write any descriptions other than those provided.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3 4.5',
                'starterCode' => '#include <iostream>
#include <iomanip>

int main() {
    int a;
    double b;
    std::cin >> a >> b;

    std::cout << "a = " << a << \'\\n\';
    // Print b and the sum to two decimal places

    return 0;
}',
                'hints' => [
                    'Enable fixed format: <code>std::cout &lt;&lt; std::fixed &lt;&lt; std::setprecision(2); </code>.',
                    'Calculate the sum as <code>a + b </code> — the conversion of <code>int </code> to <code>double </code> will be performed automatically.',
                ],
                'solution' => '#include <iostream>
#include <iomanip>

int main() {
    int a;
    double b;
    std::cin >> a >> b;

    std::cout << "a = " << a << \'\\n\';
    std::cout << std::fixed << std::setprecision(2);
    std::cout << "b = " << b << \'\\n\';
    std::cout << "suma = " << (a + b) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Data 3 and 4.5',
                        'mode' => 'output',
                        'stdin' => '3 4.5
',
                        'expect' => 'a = 3
b = 4.50
suma = 7.50',
                    ],
                    [
                        'name' => 'Data 10 and 0.25',
                        'mode' => 'output',
                        'stdin' => '10 0.25
',
                        'expect' => 'a = 10
b = 0.25
suma = 10.25',
                    ],
                    [
                        'name' => 'Negative data',
                        'mode' => 'output',
                        'stdin' => '-2 1.5
',
                        'expect' => 'a = -2
b = 1.50
suma = -0.50',
                    ],
                    [
                        'name' => 'Uses the double type',
                        'mode' => 'source',
                        'pattern' => '~\\bdouble\\b~',
                        'message' => 'Declare a double variable.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'operatory-wejscie',
            'title' => 'Operators and input',
            'summary' => 'Arithmetic, integer division, modulo and loading data.',
            'minutes' => 12,
            'xp' => 25,
            'objectives' => [
                'Load multiple values via std::cin',
                'Understand integer division and the remainder operator',
                'Output results in a predictable format',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>&gt;&gt; </code> operator reads data from standard input and skips leading whitespace. You can chain several readings: <code>std::cin &gt;&gt; a &gt;&gt; b; </code>. Values are converted to variable types, so for <code>int </code> the fractional part of the input would be stopped at a dot.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic operators',
                    'code' => '#include <iostream>

int main() {
    int a = 7;
    int b = 2;

    std::cout << a + b << \'\\n\';  // 9
    std::cout << a - b << \'\\n\';  // 5
    std::cout << a * b << \'\\n\';  // 14
    std::cout << a / b << \'\\n\';  // 3 — integer division
    std::cout << a % b << \'\\n\';  // 1 — remainder of division
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'Comparison operators (<code>==</code>, <code>!=</code>, <code>&lt; </code>, <code>&gt; </code>) return <code>bool </code>. Don\'t confuse <code>=</code> (assignment) with <code>==</code> (comparison) — this is a classic source of logic errors that the compiler won\'t always catch.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Sequence of actions',
                    'html' => 'Multiplication and division have higher priority than addition and subtraction. Brackets are free and increase readability: <code>(a + b) * 2 </code> leaves no doubt.',
                ],
            ],
            'exercise' => [
                'prompt' => 'For two integers, list all basic operations.',
                'instructions' => '<p>Load two integers <code>a </code> and <code>b </code>. Print five lines:</p><pre class="inline-output">suma: 9
roznica: 5
iloczyn: 14
iloraz: 3
reszta: 1 </pre><p>The example above is for <code>a = 7 </code>, <code>b = 2 </code>. Use integer division and the <code>%</code> operator. Assume that <code>b </code> is not zero.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '7 2',
                'starterCode' => '#include <iostream>

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "suma: " << (a + b) << \'\\n\';
    // Complete the remaining activities

    return 0;
}',
                'hints' => [
                    'The difference is <code>a - b </code>, the product of <code>a * b </code>.',
                    'The integer quotient is <code>a / b </code> and the remainder is returned by <code>a % b </code>.',
                ],
                'solution' => '#include <iostream>

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "suma: " << (a + b) << \'\\n\';
    std::cout << "roznica: " << (a - b) << \'\\n\';
    std::cout << "iloczyn: " << (a * b) << \'\\n\';
    std::cout << "iloraz: " << (a / b) << \'\\n\';
    std::cout << "reszta: " << (a % b) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Data 7 and 2',
                        'mode' => 'output',
                        'stdin' => '7 2
',
                        'expect' => 'suma: 9
roznica: 5
iloczyn: 14
iloraz: 3
reszta: 1',
                    ],
                    [
                        'name' => 'Data 20 and 6',
                        'mode' => 'output',
                        'stdin' => '20 6
',
                        'expect' => 'suma: 26
roznica: 14
iloczyn: 120
iloraz: 3
reszta: 2',
                    ],
                    [
                        'name' => 'Uses the % operator',
                        'mode' => 'source',
                        'pattern' => '~%\\s*b~',
                        'message' => 'Calculate the remainder of the division using the % operator.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'decyzje-switch',
            'title' => 'Decisions and switch',
            'summary' => 'if, else if, switch and input validation.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Build conditions with if and else',
                'Use switch for multiple variants',
                'Reject invalid input',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>if </code> statement executes the block when the condition is true. The string <code>else if </code> checks subsequent cases, and <code>else </code> handles everything else. Remember that a condition in C++ does not have to be of type <code>bool </code> — zero means false, any other value means true.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Rating classification',
                    'code' => '#include <iostream>

int main() {
    int punkty;
    std::cin >> punkty;

    if (punkty < 0 || punkty > 100) {
        std::cout << "Blad\\n";
    } else {
        switch (punkty / 10) {
            case 10:
            case 9:
                std::cout << "A\\n";
                break;
            case 8:
                std::cout << "B\\n";
                break;
            case 7:
                std::cout << "C\\n";
                break;
            case 6:
                std::cout << "D\\n";
                break;
            default:
                std::cout << "F\\n";
                break;
        }
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>switch </code> compares the integer value with <code>case </code> labels.',
                        'Without <code>break </code>, execution "jumps" to the next case — sometimes this is intentional, but usually it\'s a bug.',
                        '<code>default </code> supports values outside the case list.',
                        'We combine conditions with operators <code>&amp;&amp; </code> (and), <code>||</code> (or) and <code>! </code> (no).',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Ranges in switch',
                    'html' => '<code>switch </code> does not accept ranges of type <code>case 80..89 </code>. That\'s why we divide the points by 10 — this way we turn the ranges into single values. For more complex conditions, <code>if </code> / <code>else if </code> are more convenient.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Convert points 0–100 to a letter grade of A–F.',
                'instructions' => '<p>Load integer <code>punkty </code>. Print <code>Ocena: X </code>, where 0–59.</li></ul><p>For values outside the range 0–100, print <code>Blad </code>. Use <code>switch </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '95',
                'starterCode' => '#include <iostream>

int main() {
    int punkty;
    std::cin >> punkty;

    // Check the range and write a rating

    return 0;
}',
                'hints' => [
                    'First reject negative values and values greater than 100.',
                    'In <code>switch (punkty / 10)</code>, combine <code>case 10: </code> and <code>case 9: </code>.',
                    'Don\'t forget <code>break </code> after each variant.',
                ],
                'solution' => '#include <iostream>

int main() {
    int punkty;
    std::cin >> punkty;

    if (punkty < 0 || punkty > 100) {
        std::cout << "Blad\\n";
        return 0;
    }

    switch (punkty / 10) {
        case 10:
        case 9:
            std::cout << "Ocena: A\\n";
            break;
        case 8:
            std::cout << "Ocena: B\\n";
            break;
        case 7:
            std::cout << "Ocena: C\\n";
            break;
        case 6:
            std::cout << "Ocena: D\\n";
            break;
        default:
            std::cout << "Ocena: F\\n";
            break;
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => '95 points is A',
                        'mode' => 'output',
                        'stdin' => '95
',
                        'expect' => 'Ocena: A',
                    ],
                    [
                        'name' => '84 points is B',
                        'mode' => 'output',
                        'stdin' => '84
',
                        'expect' => 'Ocena: B',
                    ],
                    [
                        'name' => '71 points is C',
                        'mode' => 'output',
                        'stdin' => '71
',
                        'expect' => 'Ocena: C',
                    ],
                    [
                        'name' => '60 points is a D',
                        'mode' => 'output',
                        'stdin' => '60
',
                        'expect' => 'Ocena: D',
                    ],
                    [
                        'name' => '42 points are F',
                        'mode' => 'output',
                        'stdin' => '42
',
                        'expect' => 'Ocena: F',
                    ],
                    [
                        'name' => 'Value out of range',
                        'mode' => 'output',
                        'stdin' => '101
',
                        'expect' => 'Blad',
                    ],
                    [
                        'name' => 'Uses switch',
                        'mode' => 'source',
                        'pattern' => '~\\bswitch\\s*\\(~',
                        'message' => 'The task requires a switch statement.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'petle',
            'title' => 'Loops and accumulators',
            'summary' => 'for, while, ranges and summing data in a loop.',
            'minutes' => 14,
            'xp' => 30,
            'objectives' => [
                'Write for loops with a counter',
                'Accumulate the result in a variable',
                'Connect a loop with a condition inside',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>for </code> loop has three parts: the initialization, the continuation condition, and the step. These are all optional, but they look familiar in the classic counting from 1 to <code>n </code>. The <code>while </code> loop checks the condition before each loop, and <code>do...while </code> checks the condition after each loop.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Even sum and counter',
                    'code' => '#include <iostream>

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

    std::cout << "suma: " << suma << \'\\n\';
    std::cout << "parzyste: " << parzyste << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>++i </code> increments the counter by 1; in a for loop, the order of <code>++i </code> / <code>i++</code> does not matter to the result.',
                        '<code>suma += i </code> is short for <code>suma = suma + i </code>.',
                        '<code>i % 2 == 0 </code> checks parity.',
                        'A variable declared in the header of a loop exists only within it.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Start from scratch',
                    'html' => 'Accumulator (sum) initialize explicitly: <code>int suma = 0; </code>. An uninitialized local variable contains an undefined value — an error that the compiler may not detect.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the sum of the numbers from 1 to n and the even number in this range.',
                'instructions' => '<p>Load integer <code>n </code> (0 ≤ n ≤ 1000). Print two lines:</p><pre class="inline-output">suma: 15
parzyste: 2 </pre><p>The example is for <code>n = 5 </code>. The even numbers in the range 1..n are 2 and 4, so the result is 2. For <code>n = 0 </code> print <code>suma: 0 </code> and <code>parzyste: 0 </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5',
                'starterCode' => '#include <iostream>

int main() {
    int n;
    std::cin >> n;

    int suma = 0;
    int parzyste = 0;

    // Write a loop from 1 to n

    std::cout << "suma: " << suma << \'\\n\';
    std::cout << "parzyste: " << parzyste << \'\\n\';
    return 0;
}',
                'hints' => [
                    'The loop condition is <code>i &lt;= n </code> and the step is <code>++i </code>.',
                    'Add each value to the sum, and increment the even counter only for <code>i % 2 == 0 </code>.',
                ],
                'solution' => '#include <iostream>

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

    std::cout << "suma: " << suma << \'\\n\';
    std::cout << "parzyste: " << parzyste << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'n = 5',
                        'mode' => 'output',
                        'stdin' => '5
',
                        'expect' => 'suma: 15
parzyste: 2',
                    ],
                    [
                        'name' => 'n = 1',
                        'mode' => 'output',
                        'stdin' => '1
',
                        'expect' => 'suma: 1
parzyste: 0',
                    ],
                    [
                        'name' => 'n = 0',
                        'mode' => 'output',
                        'stdin' => '0
',
                        'expect' => 'suma: 0
parzyste: 0',
                    ],
                    [
                        'name' => 'n = 10',
                        'mode' => 'output',
                        'stdin' => '10
',
                        'expect' => 'suma: 55
parzyste: 5',
                    ],
                    [
                        'name' => 'Uses a for loop',
                        'mode' => 'source',
                        'pattern' => '~\\bfor\\s*\\(~',
                        'message' => 'The task requires a for loop.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
