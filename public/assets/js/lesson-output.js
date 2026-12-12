/* CppQuest — renderowanie wyników testów, kompilacji i wyjścia playgrounda */

import { icon } from './icons.js';
import { escapeHtml, formatDuration } from './util.js';

export function outputPlaceholder(title = 'Gotowy na test?', text = 'Uruchom kod, aby go skompilować i sprawdzić wynik testów.') {
    return `
        <div class="output-placeholder">
            <span class="terminal-glyph">${icon('terminal')}</span>
            <strong>${escapeHtml(title)}</strong>
            <p>${escapeHtml(text)}</p>
        </div>`;
}

export function outputLoading(text = 'Kompiluję kod na serwerze…') {
    return `
        <div class="run-loading">
            <span class="loader"></span>
            <span>${escapeHtml(text)}</span>
        </div>`;
}

export function formatValue(value) {
    if (value === null) return 'null';
    if (value === undefined) return 'undefined';
    if (typeof value === 'string') return value;
    if (typeof value === 'number' || typeof value === 'boolean') return String(value);
    try {
        const json = JSON.stringify(value, null, 2);
        if (json === undefined) return String(value);
        return json.length > 1200 ? `${json.slice(0, 1200)}\n…` : json;
    } catch {
        return String(value);
    }
}

function testRow(test) {
    const passed = Boolean(test.passed);
    const showValues = !passed && (test.actual !== null || test.expected !== null);
    const stdin = test.stdin || '';
    return `
        <div class="test ${passed ? 'is-pass' : 'is-fail'}">
            <span class="test-icon">${icon(passed ? 'check' : 'x')}</span>
            <div class="test-info">
                <div class="test-name">${escapeHtml(test.name || 'Test')}</div>
                <div class="test-msg">${escapeHtml(test.message || '')}</div>
                ${stdin ? `
                <div class="test-stdin">
                    <b>Wejście (stdin)</b>
                    <pre>${escapeHtml(stdin)}</pre>
                </div>` : ''}
                ${showValues ? `
                <div class="test-values">
                    <div class="test-value"><b>Otrzymano</b><pre>${escapeHtml(formatValue(test.actual))}</pre></div>
                    <div class="test-value"><b>Oczekiwano</b><pre>${escapeHtml(formatValue(test.expected))}</pre></div>
                </div>` : ''}
            </div>
        </div>`;
}

function compileFailure(result) {
    const output = result.compile?.output || 'Kompilator nie zwrócił szczegółów.';
    return `
        <div class="result-summary fail">
            <span class="result-orb">${icon('bug')}</span>
            <div class="result-copy">
                <div class="result-title">Kod się nie kompiluje</div>
                <div class="result-sub">Najpierw usuń błędy wskazane przez kompilator — testy ruszą dopiero po udanej kompilacji.</div>
            </div>
        </div>
        <div class="compile-box">
            <div class="compile-head">${icon('terminal')} Kompilator C++</div>
            <pre class="console">${escapeHtml(output)}</pre>
        </div>
        <div class="next-foot" style="margin-top:16px">
            <button class="btn btn-soft" type="button" data-rerun>${icon('refresh')} Spróbuj ponownie</button>
            <button class="btn btn-ghost" type="button" data-reveal-hints>${icon('lightbulb')} Pokaż podpowiedź</button>
            <button class="btn btn-ghost" type="button" data-open-solution>${icon('eye')} Zobacz rozwiązanie</button>
        </div>`;
}

export function renderResult(result, context = {}) {
    if (result.compiled === false) {
        return compileFailure(result);
    }

    const tests = Array.isArray(result.tests) ? result.tests : [];
    const passedCount = tests.filter((test) => test.passed).length;
    const passed = Boolean(result.passed);
    const firstTime = Boolean(context.firstTime);
    const xp = Number(result.xp) || 0;
    const standard = result.compile?.standardLabel || 'C++11';

    return `
        <div class="result-summary ${passed ? 'pass' : 'fail'}">
            <span class="result-orb">${icon(passed ? 'checkCircle' : 'xCircle')}</span>
            <div class="result-copy">
                <div class="result-title">${passed ? (firstTime ? 'Zaliczone! Lekcja ukończona' : 'Wszystkie testy przechodzą') : 'Jeszcze nie tym razem'}</div>
                <div class="result-sub">${passedCount}/${tests.length} testów · kompilacja ${standard} · ${formatDuration(result.durationMs || 0)}</div>
            </div>
            ${passed && firstTime && xp > 0 ? `<span class="result-xp">+${xp} XP</span>` : ''}
        </div>
        <div class="tests">
            ${tests.map(testRow).join('')}
        </div>
        ${result.console ? `
            <div class="console-box">
                <div class="console-title">${icon('terminal')} Wyjście diagnostyczne programu</div>
                <pre class="console">${escapeHtml(result.console)}</pre>
            </div>` : ''}
        ${(result.warnings || []).length ? `
            <div class="warnings">
                ${result.warnings.map((warning) => `<div class="warning-item">${icon('alert')} <span>${escapeHtml(warning)}</span></div>`).join('')}
            </div>` : ''}
        ${passed ? `
            <div class="next-foot" style="margin-top:16px">
                ${context.next ? `<a class="btn btn-success" href="#/lesson/${escapeHtml(context.next.id)}">${icon('arrowRight')} Następna lekcja</a>` : `<a class="btn btn-success" href="#/modules">${icon('checkCircle')} Wróć do modułów</a>`}
                <button class="btn btn-soft" type="button" data-rerun>${icon('refresh')} Uruchom ponownie</button>
            </div>` : `
            <div class="next-foot" style="margin-top:16px">
                <button class="btn btn-soft" type="button" data-reveal-hints>${icon('lightbulb')} Pokaż podpowiedź</button>
                <button class="btn btn-ghost" type="button" data-open-solution>${icon('eye')} Zobacz rozwiązanie</button>
            </div>`}
    `;
}

export function renderPlaygroundResult(result) {
    const stdout = result.stdout || '';
    const stderr = result.stderr || '';
    const timeout = Boolean(result.timedOut);
    const truncated = Boolean(result.truncated);
    const exit = Number(result.exitCode);
    const standard = result.standard || 'C++11';
    const compileTime = Number(result.compileDurationMs) || 0;

    if (result.compiled === false) {
        return `
            <div class="result-summary fail" style="margin-bottom:12px">
                <span class="result-orb">${icon('bug')}</span>
                <div class="result-copy">
                    <div class="result-title">Błąd kompilacji</div>
                    <div class="result-sub">Kompilator ${escapeHtml(standard)} odrzucił kod · ${formatDuration(compileTime)}</div>
                </div>
            </div>
            <div class="compile-box">
                <div class="compile-head">${icon('terminal')} Kompilator C++</div>
                <pre class="console">${escapeHtml(result.compileOutput || 'Brak szczegółów.')}</pre>
            </div>`;
    }

    if (timeout) {
        return `
            <div class="result-summary fail" style="margin-bottom:12px">
                <span class="result-orb">${icon('clock')}</span>
                <div class="result-copy"><div class="result-title">Przekroczono limit czasu</div><div class="result-sub">Program działał dłużej niż 4 sekundy.</div></div>
            </div>
            <pre class="console-block is-error">${escapeHtml(stderr || 'Sprawdź, czy nie ma nieskończonej pętli.')}</pre>`;
    }

    return `
        ${exit !== 0 || stderr ? `
            <div class="result-summary fail" style="margin-bottom:12px">
                <span class="result-orb">${icon('alert')}</span>
                <div class="result-copy"><div class="result-title">Program zakończył się błędem</div><div class="result-sub">Kod wyjścia: ${exit} · ${formatDuration(result.durationMs || 0)} · kompilacja ${escapeHtml(standard)}</div></div>
            </div>` : `
            <div class="result-summary pass" style="margin-bottom:12px">
                <span class="result-orb">${icon('checkCircle')}</span>
                <div class="result-copy"><div class="result-title">Skompilowano i wykonano</div><div class="result-sub">Kod wyjścia: ${exit} · kompilacja ${formatDuration(compileTime)} · program ${formatDuration(result.durationMs || 0)}</div></div>
            </div>`}
        ${stdout ? `<pre class="console-block">${escapeHtml(stdout)}</pre>` : `<p class="muted tiny">Program nie wypisał nic na standardowe wyjście.</p>`}
        ${stderr ? `<pre class="console-block is-error" style="margin-top:12px">${escapeHtml(stderr)}</pre>` : ''}
        ${truncated ? `<div class="warning-item" style="margin-top:10px">${icon('alert')} <span>Wyjście zostało obcięte do 128 kB.</span></div>` : ''}
    `;
}
