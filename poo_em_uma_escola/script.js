class pessoa {
  #cpf; 

  constructor(nome, idade, cpf) {
    this.nome = nome;
    this.idade = idade;
    this.#cpf = cpf;
  }

  mostrarCpf() {
    return this.#cpf;
  }

  falar() {
    console.log(`${this.nome} está falando.`);
  }
}


class aluno extends pessoa {
  constructor(nome, idade, cpf, curso) {
    super(nome, idade, cpf);
    this.curso = curso;
  }

  falar() {
    console.log(`aluno ${this.nome}: Estou estudando ${this.curso}.`);
  }
}


class professor extends pessoa {
  constructor(nome, idade, cpf, materia) {
    super(nome, idade, cpf);
    this.materia = materia;
  }

  falar() {
    console.log(`Professor ${this.nome}: Hoje teremos aula de ${this.materia}.`);
  }
}


class diretor extends pessoa {
  constructor(nome, idade, cpf, escola) {
    super(nome, idade, cpf);
    this.escola = escola;
  }

  falar() {
    console.log(`Diretor ${this.nome}: Bem-vindos à ${this.escola}.`);
  }
}


class funcionario extends pessoa {
  constructor(nome, idade, cpf, funcao) {
    super(nome, idade, cpf);
    this.funcao = funcao;
  }

  falar() {
    console.log(`funcionario ${this.nome}: Minha funcao e ${this.funcao}.`);
  }
}


const aluno1 = new aluno("Lucas", 17, "111.111.111-11", "Informatica");
const aluno2 = new aluno("Maria", 18, "222.222.222-22", "Administracao");

const professor1 = new professor("Carlos", 40, "333.333.333-33", "Matematica");

const diretor1 = new diretor("Roberto", 50, "444.444.444-44", "Escola Tecnica");

const funcionario1 = new funcionario("Joao", 30, "555.555.555-55", "Secretario");


aluno1.falar();
aluno2.falar();
professor1.falar();
diretor1.falar();
funcionario1.falar();


console.log(aluno1.mostrarCpf());

