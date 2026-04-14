export function getMonthlySalaryCredit(grossMonthlyCompensation) {
    if (grossMonthlyCompensation <= 0) {
        return 0;
    }

    return Math.max(5000, Math.min(35000, Math.round(grossMonthlyCompensation / 500) * 500));
}

export function getSssComponents(grossMonthlyCompensation, employeeRate = 0.05, employerRate = 0.10) {
    const msc = getMonthlySalaryCredit(grossMonthlyCompensation);

    if (msc <= 0) {
        return {
            msc: 0,
            employee: 0,
            employer: 0,
            ec: 0,
            wispTotal: 0
        };
    }

    const regularBase = Math.min(msc, 20000);
    const excessForWisp = Math.max(msc - 20000, 0);

    const regularEmployee = regularBase * employeeRate;
    const regularEmployer = regularBase * employerRate;

    const wispEmployee = excessForWisp * employeeRate;
    const wispEmployer = excessForWisp * employerRate;

    const ec = msc >= 15000 ? 30 : 10;

    return {
        msc,
        employee: regularEmployee + wispEmployee,
        employer: regularEmployer + wispEmployer + ec,
        ec,
        wispTotal: wispEmployee + wispEmployer
    };
}
