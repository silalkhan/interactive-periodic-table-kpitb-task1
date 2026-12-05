
<?php

// Calculate electron distribution in shells
function calculateElectronConfiguration($atomicNumber)
{
    if ($atomicNumber < 1 || $atomicNumber > 118) {
        return null;
    }

    // Orbital filling order
    $orbitals = [
        [1, 0, 2],  // 1s
        [2, 0, 2],  // 2s
        [2, 1, 6],  // 2p
        [3, 0, 2],  // 3s
        [3, 1, 6],  // 3p
        [4, 0, 2],  // 4s
        [3, 2, 10], // 3d
        [4, 1, 6],  // 4p
        [5, 0, 2],  // 5s
        [4, 2, 10], // 4d
        [5, 1, 6],  // 5p
        [6, 0, 2],  // 6s
        [4, 3, 14], // 4f
        [5, 2, 10], // 5d
        [6, 1, 6],  // 6p
        [7, 0, 2],  // 7s
        [5, 3, 14], // 5f
        [6, 2, 10], // 6d
        [7, 1, 6]   // 7p
    ];

    $remainingElectrons = $atomicNumber;
    $shells = [];

    foreach ($orbitals as $orbital) {

        $shellNumber = $orbital[0];
        $capacity = $orbital[2];

        $electronsToFill = min(
            $remainingElectrons,
            $capacity
        );

        if ($electronsToFill > 0) {

            if (!isset($shells[$shellNumber])) {
                $shells[$shellNumber] = 0;
            }

            $shells[$shellNumber] += $electronsToFill;
        }

        $remainingElectrons -= $electronsToFill;

        if ($remainingElectrons == 0) {
            break;
        }
    }

    // Special electron configurations
    $specialCases = [
        24 => [2, 8, 13, 1],       // Chromium
        29 => [2, 8, 18, 1],       // Copper
        41 => [2, 8, 18, 12, 1],   // Niobium
        42 => [2, 8, 18, 13, 1],   // Molybdenum
        44 => [2, 8, 18, 15, 1],   // Ruthenium
        45 => [2, 8, 18, 16, 1],   // Rhodium
        46 => [2, 8, 18, 18],      // Palladium
        47 => [2, 8, 18, 18, 1],   // Silver
        57 => [2, 8, 18, 18, 9, 2], // Lanthanum
        58 => [2, 8, 18, 19, 9, 2], // Cerium
        64 => [2, 8, 18, 25, 9, 2], // Gadolinium
        65 => [2, 8, 18, 27, 8, 2], // Terbium
        66 => [2, 8, 18, 28, 8, 2], // Dysprosium
        78 => [2, 8, 18, 32, 17, 1], // Platinum
        79 => [2, 8, 18, 32, 18, 1], // Gold
        103 => [2, 8, 18, 32, 32, 8, 3] // Lawrencium
    ];

    // Apply special configuration if available
    if (isset($specialCases[$atomicNumber])) {

        $shells = [];

        foreach ($specialCases[$atomicNumber] as $index => $electrons) {
            $shells[$index + 1] = $electrons;
        }
    }

    return $shells;
}

?>
