class wrapInterface
{
    constructor()
    {
        if (new.target === wrapInterface) 
            throw new Error("No se puede instanciar la interfaz 'wrapInterface'.");
    }

    getFormatValue()
    {
        throw new Error("El método estático 'getFormatValue()' debe ser implementado.");
    }

    getValue()
    {
        throw new Error("El método estático 'getValue()' debe ser implementado.");
    }

    set()
    {
        throw new Error("El método estático 'set()' debe ser implementado.");
    }

    focus()
    {
        throw new Error("El método estático 'focus()' debe ser implementado.");
    }

    show()
    {
        throw new Error("El método estático 'show()' debe ser implementado.");
    }

    hide()
    {
        throw new Error("El método estático 'hide()' debe ser implementado.");
    }
}