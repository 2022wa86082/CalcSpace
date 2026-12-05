'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const displayValue = document.getElementById('display-value');
    const expression = document.getElementById('expression');
    const displayLabel = document.getElementById('display-label');
    const errorMessage = document.getElementById('error-message');
    const historyList = document.getElementById('history-list');
    const clearHistoryButton = document.getElementById('clear-history');
    const keypad = document.querySelector('.keypad');

    let currentInput = '0';
    let firstOperand = null;
    let pendingOperator = null;
    let waitingForSecondOperand = false;
    let history = [];

    const symbols = {
        add: '+',
        subtract: '−',
        multiply: '×',
        divide: '÷'
    };

    function updateDisplay() {
        displayValue.textContent = currentInput;
    }

    function showError(message) {
        errorMessage.textContent = message;
        displayLabel.textContent = 'Calculation failed';
    }

    function clearError() {
        errorMessage.textContent = '';
        displayLabel.textContent = 'Ready when you are';
    }

    function clearCalculator() {
        currentInput = '0';
        firstOperand = null;
        pendingOperator = null;
        waitingForSecondOperand = false;
        expression.textContent = '';
        clearError();
        updateDisplay();
    }

    function inputDigit(digit) {
        clearError();

        if (waitingForSecondOperand) {
            currentInput = digit;
            waitingForSecondOperand = false;
        } else if (currentInput === '0') {
            currentInput = digit;
        } else if (currentInput.replace('-', '').length < 16) {
            currentInput += digit;
        }

        updateDisplay();
    }

    function inputDecimal() {
        clearError();

        if (waitingForSecondOperand) {
            currentInput = '0.';
            waitingForSecondOperand = false;
        } else if (!currentInput.includes('.')) {
            currentInput += '.';
        }

        updateDisplay();
    }

    function toggleSign() {
        clearError();

        if (Number(currentInput) !== 0) {
            currentInput = currentInput.startsWith('-')
                ? currentInput.slice(1)
                : '-' + currentInput;
        }

        updateDisplay();
    }

    function inputPercent() {
        clearError();
        currentInput = String(Number(currentInput) / 100);
        updateDisplay();
    }

    function backspace() {
        clearError();

        if (waitingForSecondOperand) {
            return;
        }

        currentInput = currentInput.length > 1
            ? currentInput.slice(0, -1)
            : '0';

        if (currentInput === '-') {
            currentInput = '0';
        }

        updateDisplay();
    }

    async function calculate(a, b, operation) {
        const response = await fetch('calculate.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ a, b, operation })
        });

        let data;

        try {
            data = await response.json();
        } catch {
            throw new Error('The server returned an invalid response.');
        }

        if (!response.ok || data.success !== true) {
            throw new Error(data.error || 'Calculation failed.');
        }

        if (typeof data.result !== 'number' || !Number.isFinite(data.result)) {
            throw new Error('The server returned an invalid result.');
        }

        return data.result;
    }

    function formatNumber(number) {
        return String(Number(number.toPrecision(12)));
    }

    function addHistory(text, result) {
        history.unshift({ text, result });
        history = history.slice(0, 10);

        historyList.replaceChildren();

        history.forEach(item => {
            const entry = document.createElement('div');
            entry.className = 'history-item';

            const calculation = document.createElement('span');
            calculation.textContent = item.text;

            const answer = document.createElement('strong');
            answer.textContent = '= ' + item.result;

            entry.append(calculation, answer);
            historyList.appendChild(entry);
        });
    }

    async function chooseOperator(operator) {
        clearError();

        const inputValue = Number(currentInput);

        if (!Number.isFinite(inputValue)) {
            showError('Please enter a valid number.');
            return;
        }

        if (pendingOperator && !waitingForSecondOperand) {
            await performCalculation();
        }

        firstOperand = Number(currentInput);
        pendingOperator = operator;
        waitingForSecondOperand = true;

        expression.textContent =
            formatNumber(firstOperand) + ' ' + symbols[operator];

        displayLabel.textContent = 'Enter the next number';
    }

    async function performCalculation() {
        if (pendingOperator === null || firstOperand === null) {
            return;
        }

        const a = firstOperand;
        const b = Number(currentInput);
        const operator = pendingOperator;
        const calculationText =
            formatNumber(a) + ' ' + symbols[operator] + ' ' + formatNumber(b);

        try {
            const result = await calculate(a, b, operator);
            const formattedResult = formatNumber(result);

            expression.textContent = calculationText + ' =';
            currentInput = formattedResult;
            displayLabel.textContent = 'Calculation complete';
            clearError();
            addHistory(calculationText, formattedResult);

            firstOperand = null;
            pendingOperator = null;
            waitingForSecondOperand = true;
            updateDisplay();
        } catch (error) {
            showError(error.message);
        }
    }

    keypad.addEventListener('click', async event => {
        const button = event.target.closest('button');

        if (!button || !keypad.contains(button)) {
            return;
        }

        if (button.dataset.digit !== undefined) {
            inputDigit(button.dataset.digit);
            return;
        }

        if (button.dataset.operator) {
            await chooseOperator(button.dataset.operator);
            return;
        }

        switch (button.dataset.action) {
            case 'clear':
                clearCalculator();
                break;
            case 'sign':
                toggleSign();
                break;
            case 'percent':
                inputPercent();
                break;
            case 'decimal':
                inputDecimal();
                break;
            case 'backspace':
                backspace();
                break;
            case 'equals':
                await performCalculation();
                break;
        }
    });

    clearHistoryButton.addEventListener('click', () => {
        history = [];
        historyList.replaceChildren();

        const empty = document.createElement('p');
        empty.id = 'history-empty';
        empty.textContent = 'Your calculations will appear here.';
        historyList.appendChild(empty);
    });

    document.addEventListener('keydown', async event => {
        if (/^[0-9]$/.test(event.key)) {
            inputDigit(event.key);
        } else if (event.key === '.') {
            inputDecimal();
        } else if (event.key === 'Backspace') {
            backspace();
        } else if (event.key === 'Escape') {
            clearCalculator();
        } else if (event.key === 'Enter' || event.key === '=') {
            event.preventDefault();
            await performCalculation();
        } else if (event.key === '+') {
            await chooseOperator('add');
        } else if (event.key === '-') {
            await chooseOperator('subtract');
        } else if (event.key === '*') {
            await chooseOperator('multiply');
        } else if (event.key === '/') {
            event.preventDefault();
            await chooseOperator('divide');
        }
    });

    // Switch between the original calculator and the three business calculators.
    const modeTabs = document.querySelectorAll('.mode-tab');
    const basicCalculator = document.getElementById('basic-calculator');
    const businessCalculators = document.getElementById('business-calculators');
    const businessResult = document.getElementById('business-result');
    const businessForms = document.querySelectorAll('.business-form');

    modeTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const mode = tab.dataset.mode;
            modeTabs.forEach(item => item.classList.toggle('active', item === tab));
            basicCalculator.hidden = mode !== 'basic';
            businessCalculators.hidden = mode === 'basic';
            businessForms.forEach(form => { form.hidden = form.dataset.operation !== mode; });
            document.querySelector('.mode-pill').textContent = tab.textContent;
            displayLabel.textContent = mode === 'basic' ? 'Ready when you are' : `${tab.textContent} calculator`;
            expression.textContent = '';
            errorMessage.textContent = '';
            if (mode !== 'basic') businessResult.textContent = 'Enter your values and calculate.';
        });
    });

    function money(value) {
        return '₹' + Number(value).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    businessForms.forEach(form => {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const operation = form.dataset.operation;
            const values = Object.fromEntries(new FormData(form).entries());
            Object.keys(values).forEach(key => { values[key] = Number(values[key]); });
            const payload = { operation, ...values };
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Calculating…';
            businessResult.textContent = 'Processing calculation…';
            try {
                const response = await fetch('calculate.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                if (!response.ok || data.success !== true) throw new Error(data.error || 'Calculation failed.');
                const result = data.result;
                let summary = '';
                let historyResult = '';
                if (operation === 'emi') {
                    summary = `<strong>Monthly EMI</strong><span class="result-primary">${money(result.monthly_emi)}</span>Total payment: <strong>${money(result.total_payment)}</strong><br>Total interest: <strong>${money(result.total_interest)}</strong><br>Number of instalments: <strong>${result.months}</strong>`;
                    historyResult = `EMI ${money(result.monthly_emi)} / month`;
                } else if (operation === 'gst') {
                    summary = `<strong>GST amount</strong><span class="result-primary">${money(result.gst)}</span>Price including GST: <strong>${money(result.total)}</strong>`;
                    historyResult = `Total ${money(result.total)} (GST ${money(result.gst)})`;
                } else {
                    summary = `<strong>You save</strong><span class="result-primary">${money(result.savings)}</span>Price after discount: <strong>${money(result.total)}</strong>`;
                    historyResult = `Final price ${money(result.total)} (saved ${money(result.savings)})`;
                }
                businessResult.innerHTML = summary;
                const description = operation.toUpperCase() + ' calculation';
                addHistory(description, historyResult);
                displayLabel.textContent = 'Calculation complete';
            } catch (error) {
                businessResult.textContent = error.message;
                displayLabel.textContent = 'Calculation failed';
            } finally {
                button.disabled = false;
                button.textContent = operation === 'emi' ? 'Calculate EMI' : operation === 'gst' ? 'Calculate GST' : 'Calculate Discount';
            }
        });
    });

    updateDisplay();
});
