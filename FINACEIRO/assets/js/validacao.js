
function ValidarMeusDados() {
    let nome = document.getElementById("nome").value
    let email = $("#email").val()

    if (nome.trim() == '') {
        alert("Preencher o campo NOME")
        $("#nome").focus()
        return false
    }
    if (email.trim() == '') {
        alert("Preencher o campo E-MAIL")
        $("#email").focus()
        return false
    }
}

function ValidarCategoria() {

    if ($("#nome_categoria").val().trim() == '') {
        alert("Preencher o campo NOME DA CATEGORIA")
        $("#nome_categoria").focus()
        return false

    }

}

function ValidarEmpresa() {

    if ($("#nome_empresa").val().trim() == '') {
        alert("Preencher o campo NOME DA EMPRESA")
        $("#nome_empresa").focus()
        return false

    }

}

function ValidarConta() {

    if ($("#nome_banco").val().trim() == '') {
        alert("Prenncher o campo NOME DO BANCO")
        $("#nome_banco").focus()
        return false

    }

    if ($("#agencia").val().trim() == '') {
        alert("Preencher o campo AGÊNCIA")
        $("#agencia").focus()
        return false

    }

    if ($("#numero_conta").val().trim() == '') {
        alert("Preencher o campo NÚMERO DA CONTA")
        $("#numero_conta").focus()
        return false

    }

    if ($("#saldo").val().trim() == '') {
        alert("Preencher o campo SALDO")
        $("#saldo").focus()
        return false

    }

}

function ValidarMovimento() {

    if ($("#tipo").val() == '') {
        alert("Preencher o campo TIPO DE MOVIMENTO")
        $("#tipo").focus()
        return false
    }

    if ($("#data").val() == '') {
        alert("Preencher o campo DATA")
        $("#data").focus()
        return false
    }


    if ($("#valor").val().trim() == '') {
        alert("Preencher o campo VALOR")
        $("#valor").focus()
        return false
    }

    if ($("#categoria").val() == '') {
        alert("Preencher o campo CATEGORIA")
        $("#categoria").focus()
        return false
    }

    if($("#empresa").val() == ''){
        alert("Preencher o campo EMPRESA")
        $("#empresa").focus()
        return false
    }

    if($("#conta").val() == ''){
        alert("Preencher o campo CONTA")
        $("#conta").focus()
        return false
    }
}

function validarConsultarPeriodo(){

    // if($("#tipo").val().trim() == ''){
    //     alert("Preencher o campo TIPO DE MOVIMENTO")
    //     $("#tipo").focus()
    //     return false
    // }

    if($("#data_inicial").val() == ''){
        alert("Preencher o campo DATA INICIAL")
        $("#data_inicial").focus()
        return false
    }

    if($("#data_final").val() == ''){
        alert("Preencher o campo DATA FINAL")
        $("#data_final").focus()
        return false
    }
}

function ValidarLogin() {

    if ($("#email").val().trim() == '') {
        alert("Preencher o campo E-MAIL")
        $("#email").focus()
        return false

    }

    if ($("#senha").val().trim() == '') {
        alert("Preencher o campo SENHA")
        $("#senha").focus()
        return false

    }

}

function ValidarCadastro() {
    let senha = $("#senha").val()
    let confirmar_senha = $("#confirmar").val()

    if ($("#nome").val().trim() == '') {
        alert("Preencher o campo NOME")
        $("#nome").focus()
        return false

    }

    if ($("#email").val().trim() == '') {
        alert("Preencher o campo E-MAIL")
        $("#email").focus()
        return false

    }

    if ($("#senha").val().trim() == '') {
        alert("Preencher o campo SENHA")
        $("#senha").focus()
        return false

    }

    if ($("#confirmar").val().trim() == '') {
        alert("Preencher o campo CONFIRMAR SENHA")
        $("#confirmar").focus()
        return false

    }

    if(senha.length < 6) {
        alert("A senha deverá conter no mínimo 6 caracteres!")
        $("#senha").focus()
        return false

    }

    if(confirmar_senha != senha) {
        alert(" A senha e o confirmar senha não conferem!")
        $("#confirmar").focus()
        return false
        
    }
}