// SPDX-License-Identifier: AGPL-3.0-or-later
import { Controller } from '@hotwired/stimulus';

/*
 * Contrôleur Stimulus pour les éléments de test/démonstration dans Cap-Imp.
 *
 * Les éléments avec data-controller="hello" utiliseront ce contrôleur.
 */
export default class extends Controller {
    connect() {
        this.element.textContent = 'Cap-Imp: Contrôleur de démonstration';
    }
}
