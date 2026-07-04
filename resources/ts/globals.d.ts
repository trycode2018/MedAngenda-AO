// Extensão do objeto window
declare global {
    interface Window {
        Alpine: typeof import('alpinejs');
        axios: typeof import('axios')['default'];
    }
}

// Declaração do módulo alpinejs (caso não exista @types)
declare module 'alpinejs' {
    const Alpine: any;
    export default Alpine;
}

// Para que o ficheiro seja tratado como módulo
export {};