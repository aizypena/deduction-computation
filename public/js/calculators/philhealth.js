export function getPhilhealthContributionBase(grossMonthlyCompensation) {
    if (grossMonthlyCompensation <= 0) {
        return 0;
    }

    return Math.max(10000, Math.min(grossMonthlyCompensation, 100000));
}

export function getPhilhealthEmployee(grossMonthlyCompensation, employeeRate = 0.025) {
    return getPhilhealthContributionBase(grossMonthlyCompensation) * employeeRate;
}

export function getPhilhealthEmployer(grossMonthlyCompensation, employerRate = 0.025) {
    return getPhilhealthContributionBase(grossMonthlyCompensation) * employerRate;
}
