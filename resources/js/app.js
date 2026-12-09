import './bootstrap';

/**
 * INUDI NeuroLab
 * Carga dinámica del atlas cerebral tridimensional.
 *
 * Three.js únicamente se carga cuando el usuario
 * ingresa al laboratorio correspondiente.
 */
if (document.getElementById('atlas-neurolab')) {
    import('./neurolab/atlas.js');
}


/**
 * ============================================================
 * INUDI NEUROLAB - MODULO 07
 * Neurona tridimensional avanzada
 * ============================================================
 *
 * Carga dinámica del laboratorio neuronal.
 * El motor tridimensional se ejecuta únicamente cuando
 * el usuario ingresa al laboratorio correspondiente.
 *
 */

if (document.getElementById('neuron3d')) {
    import('./neurolab/neuron3d.js');
}
// Modulo 33: carga diferida del atlas avanzado.
if (document.getElementById('atlas-advanced')) {
    import('./neurolab/atlas-advanced.js');
}

// INUDI Visual 36.1
if (document.querySelector('[data-visual361]')) import('./neurolab/visual361.js');

if (document.getElementById('atlas331')) { import('./neurolab/atlas331.js'); }

if (document.getElementById('atlas332')) { import('./neurolab/atlas332.js'); }
