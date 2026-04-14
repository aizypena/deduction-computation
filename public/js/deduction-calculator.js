import { getPagibigEmployee, getPagibigEmployer } from "./calculators/pagibig.js";
import { getSssComponents } from "./calculators/sss.js";
import { getPhilhealthEmployee, getPhilhealthEmployer } from "./calculators/philhealth.js";
import { calculateAnnualIncomeTax } from "./calculators/income-tax.js";

const DEFAULT_RATES = {
    pagibigEmployee: 0.02,
    pagibigEmployer: 0.02,
    sssEmployee: 0.05,
    sssEmployer: 0.10,
    philhealthEmployee: 0.025,
    philhealthEmployer: 0.025
};

const currency = new Intl.NumberFormat("en-PH", {
    style: "currency",
    currency: "PHP",
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
});

const monthlyRateInput = document.getElementById("monthly-rate");
const calculateBtn = document.getElementById("calculate-btn");
const resetBtn = document.getElementById("reset-btn");
const pagibigEmployeeRateInput = document.getElementById("pagibig-employee-rate");
const pagibigEmployerRateInput = document.getElementById("pagibig-employer-rate");
const sssEmployeeRateInput = document.getElementById("sss-employee-rate");
const sssEmployerRateInput = document.getElementById("sss-employer-rate");
const philhealthEmployeeRateInput = document.getElementById("philhealth-employee-rate");
const philhealthEmployerRateInput = document.getElementById("philhealth-employer-rate");

const pagibigAmountEl = document.getElementById("pagibig-amount");
const sssAmountEl = document.getElementById("sss-amount");
const philhealthAmountEl = document.getElementById("philhealth-amount");
const totalDeductionsEl = document.getElementById("total-deductions");
const netPayEl = document.getElementById("net-pay");
const annualTaxableIncomeEl = document.getElementById("annual-taxable-income");
const annualIncomeTaxEl = document.getElementById("annual-income-tax");
const tablePagibigEmployeeEl = document.getElementById("table-pagibig-employee");
const tablePagibigEmployerEl = document.getElementById("table-pagibig-employer");
const tableSssEmployeeEl = document.getElementById("table-sss-employee");
const tableSssEmployerEl = document.getElementById("table-sss-employer");
const tablePhilhealthEmployeeEl = document.getElementById("table-philhealth-employee");
const tablePhilhealthEmployerEl = document.getElementById("table-philhealth-employer");
const tableTotalEmployeeEl = document.getElementById("table-total-employee");
const tableTotalEmployerEl = document.getElementById("table-total-employer");
const sssDetailNoteEl = document.getElementById("sss-detail-note");
const taxDetailNoteEl = document.getElementById("tax-detail-note");
const ratesDetailNoteEl = document.getElementById("rates-detail-note");

function parseCurrencyInput(value) {
    const cleaned = value.replace(/[^0-9.]/g, "");
    const amount = Number.parseFloat(cleaned);
    return Number.isFinite(amount) ? amount : 0;
}

function formatCurrency(value) {
    return currency.format(Math.max(value, 0));
}

function formatPercent(value) {
    return (value * 100).toFixed(2).replace(/\.00$/, "") + "%";
}

function parseRateInput(value) {
    const trimmed = value.trim();

    if (!trimmed) {
        return null;
    }

    const numericValue = Number.parseFloat(trimmed);

    if (!Number.isFinite(numericValue) || numericValue < 0) {
        return null;
    }

    const normalized = numericValue <= 1 ? numericValue : numericValue / 100;
    return Math.min(normalized, 1);
}

function resolveRate(inputElement, defaultRate) {
    const parsed = parseRateInput(inputElement.value);
    return parsed ?? defaultRate;
}

function getAppliedRates() {
    return {
        pagibigEmployee: resolveRate(pagibigEmployeeRateInput, DEFAULT_RATES.pagibigEmployee),
        pagibigEmployer: resolveRate(pagibigEmployerRateInput, DEFAULT_RATES.pagibigEmployer),
        sssEmployee: resolveRate(sssEmployeeRateInput, DEFAULT_RATES.sssEmployee),
        sssEmployer: resolveRate(sssEmployerRateInput, DEFAULT_RATES.sssEmployer),
        philhealthEmployee: resolveRate(philhealthEmployeeRateInput, DEFAULT_RATES.philhealthEmployee),
        philhealthEmployer: resolveRate(philhealthEmployerRateInput, DEFAULT_RATES.philhealthEmployer)
    };
}

function calculateDeductions() {
    const grossMonthlyCompensation = parseCurrencyInput(monthlyRateInput.value);
    const appliedRates = getAppliedRates();

    const pagibigEmployee = getPagibigEmployee(grossMonthlyCompensation, appliedRates.pagibigEmployee);
    const pagibigEmployer = getPagibigEmployer(grossMonthlyCompensation, appliedRates.pagibigEmployer);
    const sssComponents = getSssComponents(grossMonthlyCompensation, appliedRates.sssEmployee, appliedRates.sssEmployer);
    const sssEmployee = sssComponents.employee;
    const sssEmployer = sssComponents.employer;
    const philhealthEmployee = getPhilhealthEmployee(grossMonthlyCompensation, appliedRates.philhealthEmployee);
    const philhealthEmployer = getPhilhealthEmployer(grossMonthlyCompensation, appliedRates.philhealthEmployer);

    const pagibigTotal = pagibigEmployee + pagibigEmployer;
    const sssTotal = sssEmployee + sssEmployer;
    const philhealthTotal = philhealthEmployee + philhealthEmployer;

    const totalContributionDeduction = pagibigTotal + sssTotal + philhealthTotal;
    const monthlyTaxableIncome = Math.max(grossMonthlyCompensation - totalContributionDeduction, 0);
    const annualTaxableIncome = monthlyTaxableIncome * 12;
    const annualIncomeTax = calculateAnnualIncomeTax(annualTaxableIncome);

    const totalDeductions = totalContributionDeduction;
    const totalEmployerShare = pagibigEmployer + sssEmployer + philhealthEmployer;
    const netPay = grossMonthlyCompensation - totalDeductions;

    pagibigAmountEl.textContent = formatCurrency(pagibigTotal);
    sssAmountEl.textContent = formatCurrency(sssTotal);
    philhealthAmountEl.textContent = formatCurrency(philhealthTotal);
    totalDeductionsEl.textContent = formatCurrency(totalDeductions);
    netPayEl.textContent = formatCurrency(netPay);
    annualTaxableIncomeEl.textContent = formatCurrency(annualTaxableIncome);
    annualIncomeTaxEl.textContent = formatCurrency(annualIncomeTax);

    tablePagibigEmployeeEl.textContent = formatCurrency(pagibigEmployee);
    tablePagibigEmployerEl.textContent = formatCurrency(pagibigEmployer);
    tableSssEmployeeEl.textContent = formatCurrency(sssEmployee);
    tableSssEmployerEl.textContent = formatCurrency(sssEmployer);
    tablePhilhealthEmployeeEl.textContent = formatCurrency(philhealthEmployee);
    tablePhilhealthEmployerEl.textContent = formatCurrency(philhealthEmployer);
    tableTotalEmployeeEl.textContent = formatCurrency(pagibigEmployee + sssEmployee + philhealthEmployee);
    tableTotalEmployerEl.textContent = formatCurrency(totalEmployerShare);
    sssDetailNoteEl.textContent =
        "SSS Details: MSC " +
        formatCurrency(sssComponents.msc) +
        ", EC " +
        formatCurrency(sssComponents.ec) +
        " (employer-paid), WISP " +
        formatCurrency(sssComponents.wispTotal);
    ratesDetailNoteEl.textContent =
        "Rates in use: Pag-IBIG E " +
        formatPercent(appliedRates.pagibigEmployee) +
        " / ER " +
        formatPercent(appliedRates.pagibigEmployer) +
        ", SSS E " +
        formatPercent(appliedRates.sssEmployee) +
        " / ER " +
        formatPercent(appliedRates.sssEmployer) +
        ", PhilHealth E " +
        formatPercent(appliedRates.philhealthEmployee) +
        " / ER " +
        formatPercent(appliedRates.philhealthEmployer) +
        ".";
    taxDetailNoteEl.textContent =
        "Tax Details: Annual taxable income is based on (Gross minus total contribution deduction) x 12.";
}

function resetCalculator() {
    monthlyRateInput.value = "";
    pagibigEmployeeRateInput.value = "";
    pagibigEmployerRateInput.value = "";
    sssEmployeeRateInput.value = "";
    sssEmployerRateInput.value = "";
    philhealthEmployeeRateInput.value = "";
    philhealthEmployerRateInput.value = "";
    pagibigAmountEl.textContent = formatCurrency(0);
    sssAmountEl.textContent = formatCurrency(0);
    philhealthAmountEl.textContent = formatCurrency(0);
    totalDeductionsEl.textContent = formatCurrency(0);
    netPayEl.textContent = formatCurrency(0);
    annualTaxableIncomeEl.textContent = formatCurrency(0);
    annualIncomeTaxEl.textContent = formatCurrency(0);
    tablePagibigEmployeeEl.textContent = formatCurrency(0);
    tablePagibigEmployerEl.textContent = formatCurrency(0);
    tableSssEmployeeEl.textContent = formatCurrency(0);
    tableSssEmployerEl.textContent = formatCurrency(0);
    tablePhilhealthEmployeeEl.textContent = formatCurrency(0);
    tablePhilhealthEmployerEl.textContent = formatCurrency(0);
    tableTotalEmployeeEl.textContent = formatCurrency(0);
    tableTotalEmployerEl.textContent = formatCurrency(0);
    sssDetailNoteEl.textContent = "SSS Details: MSC PHP 0.00, EC PHP 0.00 (employer-paid), WISP PHP 0.00";
    ratesDetailNoteEl.textContent = "Rates in use: Defaults will apply when percentage fields are empty.";
    taxDetailNoteEl.textContent = "Tax Details: Annual taxable income is based on (Gross minus total contribution deduction) x 12.";
    monthlyRateInput.focus();
}

calculateBtn.addEventListener("click", calculateDeductions);
resetBtn.addEventListener("click", resetCalculator);

monthlyRateInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        event.preventDefault();
        calculateDeductions();
    }
});
