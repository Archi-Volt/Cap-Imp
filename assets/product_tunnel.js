// SPDX-License-Identifier: AGPL-3.0-or-later
document.addEventListener('DOMContentLoaded', () => {
    const tunnelContainer = document.getElementById('productCreator-container');
    const wrapper = document.getElementById('productCreator-wrapper');
    const steps = tunnelContainer.children;

    let currentStep = 0;
    const totalSteps = steps.length;
    let selectedValue = null;
    let domainValue = null;
    let selectedTags = [];
    let selectedConcepts = [];
    let selectedUsecases = [];
    let stepTextInputs = {};

    function updateDocumentTitle(stepIndex) {
        const stepElement = steps[stepIndex];
        const tabTitle = stepElement.getAttribute('data-tab-title');
        if (tabTitle) {
            document.title = tabTitle;
        }
    }
    updateDocumentTitle(currentStep);

    function goToPreviousStep() {
        if (currentStep > 0) {
            currentStep--;
            updateDocumentTitle(currentStep);
            tunnelContainer.style.transform = `translateX(-${currentStep * 100}%)`;
        }
    }

    function toggleSelection(choiceElement, storageArray, label) {
        const tagText = choiceElement.getAttribute('data-choice');
        if (storageArray.includes(tagText)) {
            storageArray.splice(storageArray.indexOf(tagText), 1);
            choiceElement.classList.remove('selected');
        } else {
            storageArray.push(tagText);
            choiceElement.classList.add('selected');
        }
    }

    function goToNextStep() {
        if (currentStep < totalSteps - 1) {
            currentStep++;
            updateDocumentTitle(currentStep);
            tunnelContainer.style.transform = `translateX(-${currentStep * 100}%)`;
        }
    }

    wrapper.addEventListener('click', (e) => {
        if (e.target.closest('.productCreator-choice')) return;
        /* Clic anywhere on the page to go to next page for pages 0, 2, 8, 14
        if ([0, 2, 8, 14].includes(currentStep)) {
            goToNextStep();
        }
        */
    });

    document.querySelectorAll('.productCreator-choice').forEach(choice => {
        choice.addEventListener('click', () => {
            const stepElement = choice.closest('.productCreator-step');
            const stepIndex = parseInt(stepElement.getAttribute('data-step'), 10);
            if (stepIndex === 2) {
                selectedValue = choice.getAttribute('data-choice');
            } 
            if (stepIndex === 5) {
                toggleSelection(choice, selectedTags, 'Selected tags');
            } else if (stepIndex === 6) {
                toggleSelection(choice, selectedConcepts, 'Selected concepts');
            } else if (stepIndex === 8) {
                document.querySelectorAll('.productCreator-step[data-step="8"] .productCreator-choice').forEach(el => el.classList.remove('selected'));
                domainValue = choice.getAttribute('data-choice');
                choice.classList.add('selected');
            } else if (stepIndex === 10) {
                toggleSelection(choice, selectedUsecases, 'Selected usecases');
            } else {
                goToNextStep();
            }
        });
    });

    document.querySelectorAll('.productCreator-next-button').forEach(nextBtn => {
        nextBtn.addEventListener('click', (e) => {
            e.stopPropagation();

            if ([11, 12, 13, 15, 16, 17, 18, 19].includes(currentStep)) {
                const textarea = document.querySelector(`.productCreator-step[data-step="${currentStep + 1}"] .productCreator-textarea`);
                if (textarea) {
                    stepTextInputs[`step_${currentStep + 1}`] = textarea.value.trim();
                }
            }

            if (currentStep === 6) {
                const textarea = document.querySelector('.productCreator-step[data-step="7"] .productCreator-textarea');
                if (textarea) {
                    const rawInput = textarea.value;
                    const otherConcepts = rawInput.split(';').map(c => c.trim()).filter(c => c.length > 0);
                    selectedConcepts = Array.from(new Set([...selectedConcepts, ...otherConcepts]));
                }
            }

            if (currentStep === 10) {
                const textarea = document.querySelector('.productCreator-step[data-step="11"] .productCreator-textarea');
                if (textarea) {
                    const rawInput = textarea.value;
                    const otherUsecases = rawInput.split(';').map(u => u.trim()).filter(u => u.length > 0);
                    selectedUsecases = Array.from(new Set([...selectedUsecases, ...otherUsecases]));
                }
            }

            goToNextStep();
        });
    });

    document.querySelectorAll('.productCreator-step-content').forEach(stepContent => {
        const textarea = stepContent.querySelector('.productCreator-textarea');
        const nextButton = stepContent.querySelector('.productCreator-next-button');

        if (textarea && nextButton) {
            textarea.addEventListener('input', () => {
                if (textarea.value.trim().length > 0) {
                    nextButton.removeAttribute('disabled');
                } else {
                    nextButton.setAttribute('disabled', 'disabled');
                }
            });
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('productCreator-validate-button')) {
            e.preventDefault();
            const collectedData = {
                selectedValue,
                domainValue,
                selectedTags,
                selectedConcepts,
                selectedUsecases,
                stepTextInputs
            };

            fetch(window.location.origin + '/product/create/submit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(collectedData)
            })
            .then(response => response.json())
            .then(result => {
                if (result.redirect) {
                    console.log('Redirecting to:', result.redirect);
                    window.location.href = result.redirect;
                }
            })
            .catch(error => {
                console.error('Error during form submission:', error);
            });
        }

    });

    document.getElementById('productCreator-back-button').addEventListener('click', (e) => {
        e.stopPropagation();
        goToPreviousStep();
    });
});

export {};