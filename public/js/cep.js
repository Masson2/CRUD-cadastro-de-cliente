
function formatarCEP(input) {
    let valor = input.value.replace(/\D/g, '');
    valor = valor.substring(0, 8);

    if (valor.length > 5) {
        valor = valor.substring(0, 5) + '-' + valor.substring(5);
    }

    input.value = valor;
}

function buscarCEP(valor) {

    if (!valor) return;

    let cep = valor.replace(/\D/g, '');

    if (cep.length !== 8) {
        return;
    }

    fetch(`/buscar-cep/${cep}`)
        .then(response => response.json())
        .then(data => {

            console.log(data);

            if (data.erro) {
                alert("CEP não encontrado");
                return;
            }

            document.getElementById("rua").value = data.logradouro || '';
            document.getElementById("bairro").value = data.bairro || '';
            document.getElementById("cidade").value = data.localidade || '';
            document.getElementById("uf").value = data.uf || '';

        })
        .catch(error => {
            console.error("Erro:", error);
        });

}