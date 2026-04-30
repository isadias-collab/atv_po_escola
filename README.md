# 🏛️ POO em uma Escola

## 📚 Descrição da Atividade
Atividade desenvolvida na aula 26, proposta pelo professor **Raul Porto Lopes**, com o objetivo de aplicar conceitos de **Programação Orientada a Objetos (POO)** utilizando **JavaScript** e **PHP**.

---

## 🎯 Objetivo
Criar um sistema simples de escola utilizando POO, aplicando:

- Herança  
- Polimorfismo  
- Encapsulamento  

---

## ✅ Requisitos da Atividade

- Criar classes para:
  - Aluno  
  - Professor  
  - Diretor  
  - Funcionário  

- Implementar:
  - ✔ Método `falar()` em Aluno e Professor, com mensagens diferentes  
  - ✔ Teste de herança com múltiplos objetos  
  - ✔ Encapsulamento protegendo um dado privado (CPF)  
  - ✔ Aplicar os mesmos princípios para Diretor e Funcionário  

---

## 🧠 Conceitos Aplicados

### 🔹 Herança
Todas as classes (Aluno, Professor, Diretor, Funcionário) herdam da classe base `Pessoa`.

### 🔹 Polimorfismo
O método `falar()` foi sobrescrito em cada classe, fazendo com que cada objeto tenha um comportamento diferente.

### 🔹 Encapsulamento
O atributo `cpf` foi definido como privado, sendo acessado apenas por um método público (`mostrarCpf()`).

---

## 💻 Tecnologias Utilizadas

- JavaScript  
- PHP  

---

## 🧪 Exemplos de Uso

```javascript
aluno1.falar();
// saída: aluno Lucas: Estou estudando Informatica.

professor1.falar();
// saída: Professor Carlos: Hoje teremos aula de Matematica.

console.log(aluno1.mostrarCpf());
// saída: 111.111.111-11
