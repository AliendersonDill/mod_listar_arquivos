# Módulo Listar Arquivos (mod_listarquivos) - Joomla 5.4 Native

Este é um módulo de alta performance desenvolvido para o CMS Joomla 5, projetado para realizar a listagem dinâmica de arquivos e diretórios a partir de uma pasta base dentro do diretório /images.

## 🛠️ Arquitetura e Padrões de Projeto

O módulo segue rigorosamente as especificações modernas de engenharia do Joomla 5.4, utilizando uma arquitetura baseada em serviços e injeção de dependência:

*   **Padrão Dispatcher**: A lógica de execução é centralizada em uma classe Dispatcher especializada, que orquestra a execução do módulo.
*   **Injeção de Dependência (DI)**: Utiliza um Service Provider para registrar a fábrica de dispatchers no container do sistema.
*   **Autoloading PSR-4**: O mapeamento de namespaces é realizado nativamente através do manifesto XML, garantindo o carregamento automático de classes].
*   **Padrão Helper**: Métodos utilitários para manipulação de arquivos e formatação de dados são isolados em uma classe Helper estática.

## ✨ Funcionalidades Principais

*   **Navegação Dinâmica**: Suporte para navegação entre subpastas com persistência de contexto através de parâmetros de URI.
*   **Sistema de Paginação**: Paginação integrada para otimizar a visualização de grandes volumes de arquivos.
*   **Tratamento de Arquivos Pendentes**: Identificação visual e tratamento diferenciado para arquivos que utilizam o prefixo "_pendente_".
*   **Ícones por Extensão**: Atribuição de ícones visuais baseada na extensão do arquivo com sistema de fallback.
*   **Segurança e Integridade**:
    *   **Proteção XSS**: Todos os nomes de arquivos e pastas são escapados antes da renderização no template.
    *   **Blacklist de Extensões**: Filtro rigoroso que impede a listagem de arquivos sensíveis como .php, .sql e .ini.
    *   **Validação de Path**: Verificação de caminhos reais para impedir ataques de Path Traversal fora da raiz permitida.

## 📂 Estrutura do Projeto

*   **mod_listarquivos.php**: Ponto de entrada que invoca o Dispatcher do módulo.
*   **mod_listarquivos.xml**: Manifesto de instalação e configuração de namespaces.
*   **services/provider.php**: Registro dos serviços e provedores de dispatcher no container.
*   **src/Dispatcher/Dispatcher.php**: Classe responsável pela lógica de controle e despacho do módulo.
    *   **src/Helper/ListarHelper.php**: Classe helper para manipulação de arquivos e formatação de bytes.
*   **tmpl/default.php**: Layout de visualização com tratamento de ícones e paginação.
*   **assets/**: Diretório contendo as folhas de estilo (CSS) e os ícones das extensões.

## 🚀 Instalação

1.  Compacte o diretório do módulo em um arquivo .zip.
2.  Realize o upload através do Painel Administrativo do Joomla (Sistema > Instalar > Extensões).
3.  Configure o "Diretório Base" e o "Limite de Itens" nas opções do módulo.

## 📄 Licença

Este projeto é software livre licenciado sob a GNU General Public License versão 2 ou superior.

---
Desenvolvido por **ST DILL** (2026)
*Software Engineer*