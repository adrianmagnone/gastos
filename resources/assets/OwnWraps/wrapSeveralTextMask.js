class wrapSeveralTextMask extends wrapInterface
{
    constructor(selector, functionChaged, applyMask, options = {})
    {
        super();
        this.selector = $(selector);

        this.selector.mask(applyMask, options);

        if (typeof functionChaged === 'function')
        {
            this.selector.on('change', () => functionChaged());
        }
    }

    getValue()
    {
        return '';
    }

    getText()
    {
        return '';
    }

    set(value)
    {
        
    }

    focus()
    {
        this.selector.first().focus();
    }

    show()
    {
        this.selector.show();
    }

    hide()
    {
        this.selector.hide();
    }
};