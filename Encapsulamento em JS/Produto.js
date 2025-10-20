class Produto {
    #nome;
    #preco;
    #estoque;

    constructor(nome, preco, estoque) {
        this.#nome = nome;
        this.#preco = preco;
        this.#estoque = estoque;
    }

    #getNome() {
        return this.#nome;
    }

    #getPreco() {
        return this.#preco;
    }

    #getEstoque() {
        return this.#estoque;
    }

    #setNome(nome) {
        this.#nome = nome;
    }

    #setPreco(preco) {
        if (preco >= 0) {
            this.#preco = preco;
        } else {
            console.log("Preço não pode ser menor que zero!");
        }
    }

    #setEstoque(estoque) {
        if (estoque >= 0) {
            this.#estoque = estoque;
        } else {
            console.log("Estoque número negativo!");
        }
    }

    vender(quantidade) {
        if (quantidade <= this.#estoque) {
            this.#estoque -= quantidade;
        } else {
            console.log("Erro! Estoque insuficiente.");
        }
    }

    getDetalhes() {
        return {
            nome: this.#getNome(),
            preco: this.#getPreco(),
            estoque: this.#getEstoque()
        };
    }
}

const produto = new Produto("Camiseta", 59.90, 10);

// Exibir informações antes da venda
console.log("Produto: " + produto.getDetalhes().nome);
console.log("Preço: R$ " + produto.getDetalhes().preco);
console.log("Estoque: " + produto.getDetalhes().estoque + " unidades");

produto.vender(10);

console.log("\nApós a venda:");
console.log("Produto: " + produto.getDetalhes().nome);
console.log("Preço: R$ " + produto.getDetalhes().preco);
console.log("Estoque: " + produto.getDetalhes().estoque + " unidades");
