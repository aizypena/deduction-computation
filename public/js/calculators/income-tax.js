export function calculateAnnualIncomeTax(annualTaxableIncome) {
    if (annualTaxableIncome <= 250000) {
        return 0;
    }

    if (annualTaxableIncome <= 400000) {
        return (annualTaxableIncome - 250000) * 0.15;
    }

    if (annualTaxableIncome <= 800000) {
        return 22500 + (annualTaxableIncome - 400000) * 0.20;
    }

    if (annualTaxableIncome <= 2000000) {
        return 102500 + (annualTaxableIncome - 800000) * 0.25;
    }

    if (annualTaxableIncome <= 8000000) {
        return 402500 + (annualTaxableIncome - 2000000) * 0.30;
    }

    return 2202500 + (annualTaxableIncome - 8000000) * 0.35;
}
