<div class="row justify-content-center">
    <h1 class="h3 mb-4 text-center">Page A</h1>

    <div id="buy-cow">
        <div class="alert alert-danger text-center d-none" id="error-content"></div>

        <button type="button" id="btn-buy-cow" class="btn btn-success btn-lg">Buy a cow</button>
    </div>
</div>

<script>
    const showError = (message) => {
        document.querySelector("#error-content").classList.remove('d-none');
        document.querySelector("#error-content").textContent = message;
    }

    const hideError = () => {
        document.querySelector("#error-content").classList.add('d-none');
        document.querySelector("#error-content").textContent = '';
    }

    document.querySelector("#btn-buy-cow").addEventListener('click', (event) => {
        event.target.disabled = true;

        fetch('/page-a/buy-cow', {'method': 'POST'})
            .then(response => {
                if(!response.ok || response.redirected) {
                    throw new Error();
                }
                
                document.querySelector('#buy-cow').innerHTML = `<div class="alert alert-success text-center">thankYou</div>`;
            })
            .catch(exception => {
                event.target.disabled = false;
                
                showError("Something went wrong. Try again.");
            });
    });
</script>