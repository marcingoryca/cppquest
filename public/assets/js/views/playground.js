/* CppQuest — playground */

import { t } from '../i18n.js';

import { Store } from '../store.js';
import { icon } from '../icons.js';
import { runPlayground } from '../api.js';
import { createEditor } from '../editor.js';
import { outputPlaceholder, renderPlaygroundResult } from '../lesson-output.js';
import { copyText, debounce, escapeHtml, toast } from '../util.js';

const EXAMPLES = [
    {
        id: 'podstawy',
        label: t("Podstawy i STL", "Basics and STL"),
        standard: 'c++11',
        code: `#include <iostream>
#include <string>
#include <vector>

int main() {
    std::vector<std::string> topics{"typy", "funkcje", "kolekcje"};

    std::cout << "Witaj w CppQuest!\\n";
    for (const auto& topic : topics) {
        std::cout << "- " << topic << '\\n';
    }

    std::cout << "Podaj imię: ";
    std::string name;
    if (std::cin >> name) {
        std::cout << "Cześć, " << name << "!\\n";
    }
    return 0;
}
`,
        stdin: 'Kursant\n',
    },
    {
        id: 'algorytmy',
        label: t("Algorytmy i lambdy", "Algorithms and lambdas"),
        standard: 'c++11',
        code: `#include <algorithm>
#include <iostream>
#include <numeric>
#include <string>
#include <vector>

struct Person {
    std::string name;
    int score;
};

int main() {
    std::vector<Person> people{
        {"Ala", 82}, {"Tomek", 47}, {"Marta", 91}, {"Kuba", 65}
    };

    std::sort(people.begin(), people.end(),
              [](const Person& a, const Person& b) { return a.score > b.score; });

    std::vector<int> scores;
    for (const auto& person : people) {
        scores.push_back(person.score);
    }

    std::cout << "Ranking:\\n";
    for (const auto& person : people) {
        std::cout << "- " << person.name << ": " << person.score << '\\n';
    }

    double average = std::accumulate(scores.begin(), scores.end(), 0.0) / scores.size();
    std::cout << "Średnia: " << average << '\\n';
}
`,
    },
    {
        id: 'obiekty',
        label: t("OOP i polimorfizm", "OOP and polymorphism"),
        standard: 'c++11',
        code: `#include <iostream>
#include <memory>
#include <string>
#include <vector>

class Shape {
public:
    virtual ~Shape() = default;
    virtual double area() const = 0;
    virtual std::string name() const = 0;
};

class Circle : public Shape {
    double radius;
public:
    explicit Circle(double r) : radius(r) {}
    double area() const override { return 3.14159 * radius * radius; }
    std::string name() const override { return "Koło"; }
};

class Rectangle : public Shape {
    double width, height;
public:
    Rectangle(double w, double h) : width(w), height(h) {}
    double area() const override { return width * height; }
    std::string name() const override { return "Prostokąt"; }
};

int main() {
    std::vector<std::unique_ptr<Shape>> shapes;
    shapes.emplace_back(new Circle(2.0));
    shapes.emplace_back(new Rectangle(3.0, 4.0));

    for (const auto& shape : shapes) {
        std::cout << shape->name() << ": " << shape->area() << '\\n';
    }
}
`,
    },
    {
        id: 'watki',
        label: t("Współbieżność", "Concurrency"),
        standard: 'c++11',
        code: `#include <iostream>
#include <mutex>
#include <thread>
#include <vector>

int main() {
    const int workers = 4;
    const int steps = 100000;
    long long total = 0;
    std::mutex guard;
    std::vector<std::thread> threads;

    for (int i = 0; i < workers; ++i) {
        threads.emplace_back([&]() {
            long long local = 0;
            for (int j = 0; j < steps; ++j) {
                local += 1;
            }
            std::lock_guard<std::mutex> lock(guard);
            total += local;
        });
    }

    for (auto& thread : threads) {
        thread.join();
    }

    std::cout << "Suma: " << total << '\\n';
}
`,
    },
    {
        id: 'nowoczesny',
        label: t("C++20: ranges i koncepty", "C++20: ranges and concepts"),
        standard: 'c++20',
        code: `#include <concepts>
#include <iostream>
#include <ranges>
#include <vector>

template <std::integral T>
T twice(T value) {
    return value * 2;
}

int main() {
    std::vector<int> numbers{1, 2, 3, 4, 5, 6};

    auto even = numbers
        | std::views::filter([](int n) { return n % 2 == 0; })
        | std::views::transform([](int n) { return n * 10; });

    for (int value : even) {
        std::cout << value << ' ';
    }
    std::cout << "\\ntwice(21) = " << twice(21) << '\\n';
}
`,
    },
];

const STANDARDS = [
    { id: 'c++11', label: 'C++11' },
    { id: 'c++14', label: 'C++14' },
    { id: 'c++17', label: 'C++17' },
    { id: 'c++20', label: 'C++20' },
    { id: 'c++23', label: 'C++23' },
];

export function playgroundView() {
    const saved = Store.state.playground.code;
    const initial = saved || EXAMPLES[0].code;
    const savedStdin = Store.state.playground.stdin ?? EXAMPLES[0].stdin ?? '';

    return {
        html: `
        <div class="page page-wide">
            <div class="playground-hero">
                <div>
                    <span class="eyebrow">${icon('playground')} ${t("Piaskownica", "Sandbox")}</span>
                    <h1>${t("Playground C++", "Playground C++")}</h1>
                    <p>${t("Pisz dowolny kod C++, skompiluj go prawdziwym kompilatorem i uruchom w izolowanym katalogu. Bez testów i ocen — tylko Ty, kompilator i eksperymenty. Kod zapisuje się lokalnie w przeglądarce.", "Write any C++ code, compile it with a real compiler and run it in an isolated directory. No tests or evaluations — just you, the compiler and experiments. The code is saved locally in the browser.")}</p>
                </div>
                <div class="hero-actions">
                    <span class="pill">${icon('shield')} ${t("Limit czasu · 4 s", "Timeout · 4 s")}</span>
                    <span class="pill">${icon('code')} ${escapeHtml(window.CPPQUEST?.compiler?.name || t("Kompilator C++", "C++ compiler"))}</span>
                </div>
            </div>

            <div class="playground-bar">
                <label class="example-select">
                    <span class="sr-only">${t("Wybierz przykład", "Select an example")}</span>
                    <select data-example>
                        ${EXAMPLES.map((example) => `<option value="${example.id}">${escapeHtml(example.label)}</option>`).join('')}
                    </select>
                </label>
                <label class="example-select" title="${t("Standard języka", "Language standard")}">
                    <span class="sr-only">${t("Standard C++", "C++ standard")}</span>
                    <select data-standard>
                        ${STANDARDS.map((standard) => `<option value="${standard.id}" ${standard.id === 'c++11' ? 'selected' : ''}>${standard.label}</option>`).join('')}
                    </select>
                </label>
                <button class="btn btn-primary" type="button" data-run>${icon('play')} ${t("Kompiluj i uruchom", "Compile and run")}</button>
                <button class="btn btn-soft" type="button" data-reset>${icon('rotate')} ${t("Wyczyść", "Clear")}</button>
                <button class="btn btn-ghost" type="button" data-copy>${icon('copy')} ${t("Kopiuj kod", "Copy code")}</button>
                <span class="spacer" style="flex:1"></span>
                <span class="tiny muted">${t("Skrót:", "Shortcut:")} <kbd class="kbd">Ctrl</kbd> + <kbd class="kbd">Enter</kbd></span>
            </div>

            <details class="stdin-panel" ${savedStdin ? '' : 'open'}>
                <summary>${icon('terminal')} ${t("Dane wejściowe (stdin)", "Input (stdin)")} <span class="tiny muted">${t("— opcjonalne", "— optional")}</span></summary>
                <textarea class="input" data-stdin rows="3" spellcheck="false" placeholder="${t("Np. 3&#10;1 2 3", "e.g. 3&#10;1 2 3")}">${escapeHtml(savedStdin)}</textarea>
            </details>

            <div class="playground-grid">
                <div class="playground-editor" id="playground-editor"></div>
                <div class="playground-output">
                    <div class="output-head">
                        ${icon('terminal')} ${t("Konsola", "Console")}
                        <span class="run-state" data-run-state>${t("Gotowy", "Ready")}</span>
                    </div>
                    <div class="output-body" id="playground-output-body">
                        ${outputPlaceholder(t("Piaskownica czeka", "The playground is waiting"), t("Wpisz kod i uruchom go. Wynik kompilacji, output i błędy pojawią się tutaj.", "Enter the code and run it. The compilation result, output and errors will appear here."))}
                    </div>
                </div>
            </div>

            <div class="playground-hints">
                <span data-standard-hint>${icon('info')} ${t("Dostępne: biblioteka standardowa C++11, wątki, kontenery, algorytmy, strumienie.", "Available: C++11 standard library, threads, containers, algorithms, streams.")}</span>
                <span>${t("Niedostępne celowo:", "Intentionally unavailable:")} <code>system()</code>, <code>popen()</code>${t(", tworzenie procesów i gniazda sieciowe.", ", process creation and web sockets.")}</span>
            </div>
        </div>`,
        mount(root) {
            const output = root.querySelector('#playground-output-body');
            const state = root.querySelector('[data-run-state]');
            const stdinInput = root.querySelector('[data-stdin]');
            const standardSelect = root.querySelector('[data-standard]');
            const standardHint = root.querySelector('[data-standard-hint]');
            let running = false;
            let saveDebounced = () => {};

            const updateStandardHint = () => {
                if (!standardSelect || !standardHint) return;
                const standard = STANDARDS.find((item) => item.id === standardSelect.value) || STANDARDS[0];
                standardHint.innerHTML = `${icon('info')} ${t("Dostępne: biblioteka standardowa", "Available: standard library")} ${escapeHtml(standard.label)}${t(", wątki, kontenery, algorytmy, strumienie.", ", threads, containers, algorithms, streams.")}`;
            };

            updateStandardHint();
            standardSelect?.addEventListener('change', updateStandardHint);

            const editor = createEditor(root.querySelector('#playground-editor'), initial, () => {
                saveDebounced();
            });

            saveDebounced = debounce(() => {
                Store.savePlayground(editor.getValue(), stdinInput ? stdinInput.value : null);
            }, 500);

            stdinInput?.addEventListener('input', () => saveDebounced());

            root.querySelector('[data-reset]')?.addEventListener('click', () => {
                editor.setValue(`#include <iostream>

int main() {
    std::cout << "Witaj w CppQuest!" << std::endl;
    return 0;
}
`);
                if (stdinInput) stdinInput.value = '';
                Store.savePlayground(editor.getValue(), '');
                output.innerHTML = outputPlaceholder(t("Nowy szkic", "New sketch"), t("Zacznij pisać — kod i dane wejściowe zapiszą się automatycznie.", "Start typing — the code and input will save automatically."));
                if (state) state.textContent = t("Gotowy", "Ready");
                editor.focus();
            });

            root.querySelector('[data-copy]')?.addEventListener('click', async () => {
                const ok = await copyText(editor.getValue());
                toast(ok ? t("Skopiowano kod", "Code copied") : t("Nie udało się skopiować", "Failed to copy"), '', ok ? 'success' : 'error', 2200);
            });

            root.querySelector('[data-example]')?.addEventListener('change', (event) => {
                const example = EXAMPLES.find((item) => item.id === event.target.value);
                if (!example) return;
                editor.setValue(example.code);
                if (stdinInput) stdinInput.value = example.stdin || '';
                if (standardSelect) standardSelect.value = example.standard || 'c++11';
                updateStandardHint();
                editor.focus();
                Store.savePlayground(example.code, example.stdin || '');
                toast(t("Wczytano przykład", "Example loaded"), example.label, 'info', 2200);
            });

            async function run() {
                if (running) return;
                const code = editor.getValue();
                if (!code.trim()) {
                    toast(t("Edytor jest pusty", "Editor is empty"), t("Wpisz kod, zanim uruchomisz playground.", "Enter the code before running the playground."), 'warning');
                    return;
                }

                running = true;
                output.innerHTML = `<div class="run-loading"><span class="loader"></span><span>${t("Kompiluję i uruchamiam…", "Compiling and running…")}</span></div>`;
                if (state) state.textContent = t("Kompilacja…", "Compilation…");
                const runButtons = root.querySelectorAll('[data-run]');
                runButtons.forEach((button) => {
                    button.disabled = true;
                    button.dataset.label = button.innerHTML;
                    button.innerHTML = `<span class="spinner"></span> ${t("Kompiluję…", "Compiling…")}`;
                });

                const stdin = stdinInput ? stdinInput.value : '';
                Store.savePlayground(code, stdin);

                try {
                    const data = await runPlayground(code, stdin, standardSelect ? standardSelect.value : 'c++11');
                    output.innerHTML = renderPlaygroundResult(data.result);
                    if (state) {
                        state.textContent = data.result.compiled === false
                            ? t("Błąd kompilacji", "Compilation error")
                            : data.result.timedOut
                                ? 'Timeout'
                                : data.result.exitCode === 0 ? 'OK' : t("Błąd", "Error");
                    }
                    const achievements = Store.recordPlaygroundRun();
                    document.dispatchEvent(new CustomEvent('pq:progress'));
                    achievements.forEach((achievement) => {
                        setTimeout(() => toast(t("Nowe osiągnięcie!", "New achievement!"), achievement.title, 'success', 5000), 250);
                    });
                } catch (error) {
                    output.innerHTML = `
                        <div class="result-summary fail">
                            <span class="result-orb">${icon('xCircle')}</span>
                            <div class="result-copy">
                                <div class="result-title">${t("Nie udało się uruchomić kodu", "The code failed to run")}</div>
                                <div class="result-sub">${escapeHtml(error.message)}</div>
                            </div>
                        </div>`;
                    if (state) state.textContent = t("Błąd", "Error");
                    toast(t("Błąd playgrounda", "Playground error"), error.message, 'error');
                } finally {
                    running = false;
                    runButtons.forEach((button) => {
                        button.disabled = false;
                        if (button.dataset.label) button.innerHTML = button.dataset.label;
                    });
                }
            }

            root.querySelector('[data-run]')?.addEventListener('click', run);
            editor.getWrapper().addEventListener('keydown', (event) => {
                if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                    event.preventDefault();
                    run();
                }
            });
        },
    };
}
