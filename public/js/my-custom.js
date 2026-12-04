
async function addQuestion() {

    // Get input values
    const questionInput = document.getElementById('qin');
    const question = questionInput.value.trim();

    const gameId = document.getElementById('game_id').value;
    const playerId = document.getElementById('player_id').value;

    const form = document.getElementById('fQ');

    const warn = document.getElementById('warn');
    const err = document.getElementById('err');

    // Clear previous messages
    warn.textContent = '';
    err.textContent = '';

    // Validate question
    if (!question) {
        err.textContent = 'Please enter a question.';
        return;
    }

    try {

        // Send POST request to Laravel
        const response = await fetch(form.action, {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value
            },

            body: JSON.stringify({
                question: question,
                game_id: gameId,
                player_id: playerId
            })
        });

        const data = await response.json();

        // Handle validation errors
        if (!response.ok) {
            if (response.status === 422) {
                err.textContent = Object.values(data.errors || {})
                    .flat()
                    .join(' ');
            } else {
                err.textContent = data.message || 'Something went wrong.';
            }

            return;
        }

        // Successfully inserted
        if (data.success) {

            const ul = document.querySelector('#qlist .qs');

            // Create new list item
            const li = document.createElement('li');

            const span = document.createElement('span');
            span.textContent = data.question.question;

            li.appendChild(span);

            // Add to question list
            ul.appendChild(li);

            // Update question count
            const count = ul.querySelectorAll('li').length;

            document.getElementById('qcount').textContent =
                `${count} question${count !== 1 ? 's' : ''} added`;

            // Clear input
            questionInput.value = '';

            warn.textContent = data.message;
        }

    } catch (error) {

        console.error(error);
        err.textContent = 'Unable to connect to the server.';

    }
}

