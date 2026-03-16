# DowntimeUI

Interface elegante e minimalista para páginas de manutenção.

**DowntimeUI** substitui a tradicional página "site em manutenção" por uma experiência visual refinada, com mensagens dinâmicas, tipografia elegante e um layout moderno pensado para momentos em que seu sistema precisa ficar temporariamente offline.

Em vez de parecer um erro ou falha, o downtime passa a transmitir **controle, transparência e profissionalismo**.

---

## ✨ Features

* 🎭 **Mensagens dinâmicas**

  * Frases inteligentes exibidas aleatoriamente a cada carregamento.

* 🕒 **Data e hora em tempo real**

  * Exibe horário e data do servidor automaticamente.

* 🎨 **Design minimalista**

  * Interface escura, elegante e moderna.

* ⚡ **Extremamente leve**

  * Apenas um arquivo PHP.

* 📱 **Totalmente responsivo**

  * Funciona perfeitamente em desktop, tablet e mobile.

* 🧩 **Fácil personalização**

  * Mensagens podem ser alteradas diretamente no array do PHP.

* 🛡 **Seguro**

  * Uso de `htmlspecialchars` para evitar XSS.

---

## 📸 Preview

DowntimeUI apresenta:

* título dinâmico
* subtexto contextual
* status de manutenção
* data e hora atual
* animações sutis
* layout elegante

Tudo em uma única página leve.

---

## 📦 Estrutura

```
DowntimeUI
 └── index.php
```

Todo o projeto funciona com **um único arquivo**.

---

## 🚀 Instalação

1. Copie o arquivo para seu servidor web.

```
/var/www/html/index.php
```

2. Configure seu servidor para servir esta página durante manutenção.

---

### Apache

```
ErrorDocument 503 /index.php
```

---

### Nginx

```
error_page 503 /index.php;
```

Ou simplesmente substitua temporariamente a página principal do site.

---

## 🛠 Requisitos

* PHP 7.4+
* Apache / Nginx ou qualquer servidor com suporte a PHP

Nenhuma dependência externa é necessária.

---

## 🎨 Tipografia

O projeto utiliza:

* **Cormorant Garamond**
* **Courier Prime**

Carregadas via Google Fonts para garantir estética editorial moderna.

---

## 💡 Filosofia

Downtime não precisa parecer falha.

Uma boa interface de manutenção comunica que:

* o sistema está sob controle
* melhorias estão sendo feitas
* o serviço retornará em breve

**DowntimeUI transforma um momento técnico em uma experiência elegante.**

---

## 📄 Licença

MIT License

---

## ☕ Autor

Criado para tornar páginas de manutenção menos feias e mais profissionais
