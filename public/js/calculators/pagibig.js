export function getPagibigEmployee(grossMonthlyCompensation, employeeRate = 0.02) {
    if (grossMonthlyCompensation <= 0) {
        return 0;
    }

    return grossMonthlyCompensation * employeeRate;
}

export function getPagibigEmployer(grossMonthlyCompensation, employerRate = 0.02) {
    if (grossMonthlyCompensation <= 0) {
        return 0;
    }

    return grossMonthlyCompensation * employerRate;
}
