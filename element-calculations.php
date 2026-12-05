
<?php

require_once "electron-configuration.php";

// Protons = Atomic number
// Electrons = Atomic number (for a neutral atom)
// Neutrons = Rounded atomic mass - Atomic number
// Occupied shells = Number of occupied electron shells
// Valence electrons = Electrons in the outermost shell

// Calculate all element properties
function calculateElementProperties($element)
{
    $atomicNumber = $element['atomic_number'];


    $protons = $atomicNumber;
    $electrons = $atomicNumber;


    $massNumber = round($element['atomic_mass']);
    $neutrons = $massNumber - $atomicNumber;

    // Calculate electron configuration
    $electronConfig = calculateElectronConfiguration(
        $atomicNumber
    );

    // Count occupied electron shells
    $shells = $electronConfig !== null
        ? count($electronConfig)
        : null;

    // Calculate outermost shell electrons
    $valenceElectrons = null;

    if ($electronConfig !== null && !empty($electronConfig)) {

        $outermostShell = max(array_keys($electronConfig));

        $valenceElectrons = $electronConfig[$outermostShell];
    }

    return [
        'protons' => $protons,
        'electrons' => $electrons,
        'neutrons' => $neutrons,
        'shells' => $shells,
        'electronic_config' => $electronConfig,
        'valence_electrons' => $valenceElectrons
    ];
}

?>
