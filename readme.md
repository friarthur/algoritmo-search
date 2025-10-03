# MVP - Busca de Serviços Próximos

Este projeto é um **MVP (Minimum Viable Product)** desenvolvido em **PHP 8.3**, **JavaScript**, **HTML** e **SQL**, estruturado no modelo **MVC (Model-View-Controller)**.
O objetivo é validar a ideia de um buscador de serviços por bairro e categoria, exibindo resultados em cards e também em um mapa interativo. Este MVP faz parte da evolução do **Agendwork**, plataforma de agendamentos e gestão para profissionais e empresas.

---

## 🎯 Objetivo do Projeto

O MVP tem como foco principal permitir que um usuário:

* Busque por serviços em uma determinada **categoria** (ex: barbearia, salão, oficina).
* Filtre por **bairro/endereço** para obter resultados mais próximos.
* Veja os resultados em **cards modernos**, contendo informações como nome, endereço, categoria e distância aproximada.
* Visualize os resultados no **mapa interativo** (Leaflet + OpenStreetMap), com marcadores e distâncias calculadas em tempo real.

Este MVP será futuramente incorporado ao **Agendwork**, como uma das funcionalidades principais de localização de empresas e serviços, ajudando clientes a encontrarem profissionais mais próximos.

---

## 🛠️ Tecnologias Utilizadas

* **PHP 8.3** → back-end da aplicação, conexão com banco e regra de negócio.
* **SQL (MySQL)** → armazenamento dos serviços, com latitude e longitude.
* **HTML5** → estruturação das páginas.
* **CSS simples** → estilização dos cards e formulários.
* **JavaScript** → captura da geolocalização do usuário e integração com o mapa.
* **Leaflet.js + OpenStreetMap** → exibição do mapa interativo e marcação de serviços.
* **MVC** → separação de responsabilidades entre conexão, controle da busca e exibição.

---

## 🔍 Como Funciona

1. O usuário acessa a tela inicial e insere um **bairro** e/ou **categoria**.
2. O sistema captura automaticamente a **geolocalização** do usuário (latitude e longitude).
3. A busca é feita no banco de dados (`services`), filtrando por endereço e categoria.
4. Para cada serviço encontrado:

   * É exibido um **card** com as informações principais.
   * É calculada a **distância em metros** até o usuário, usando a fórmula de **Haversine**.
   * É colocado um **marcador no mapa**, mostrando nome, endereço e distância.
5. Os resultados são ordenados pela distância mais próxima.

---

## 📂 Estrutura Básica (MVC)

* **core/** → conexão e configuração do banco.
* **controllers/** → lógica de busca (ex: SearchController).
* **models/** → entidade `Service`, que representa os dados vindos do banco.
* **views/** → páginas HTML/PHP exibindo formulário, cards e mapa.
* **public/** → ponto de entrada (`index.php`).

---

## 🚀 Próximos Passos

* Integração com o **Agendwork**.
* Permitir que empresas cadastrem seus próprios serviços diretamente.
* Melhorar filtros (ex: horário de funcionamento, preço, avaliação).
* Adicionar **sistema de login** e personalização de resultados.
* Implementar **cache de localização** para pesquisas mais rápidas.

---

## 📌 Conclusão

Este MVP mostra a viabilidade de integrar **busca inteligente + geolocalização** dentro da plataforma Agendwork.
Com ele, usuários encontram rapidamente serviços próximos, e empresas ganham visibilidade de forma prática e moderna.

O projeto é apenas um **protótipo funcional**, mas serve como base para as próximas evoluções do Agendwork.
