class wrapText extends wrapInterface
{
	constructor(selector, functionChaged)
	{
        super();
        this.textBox = document.querySelector(selector);

        if (typeof functionChaged === 'function')
        {
            this.textBox.addEventListener('change', () => functionChaged());

            //this.textBox.on('change', () => functionChaged())
		};
    }

    getValue()
    {
    	return this.textBox.value;
    }

    getText()
    {
        return this.textBox.value;
    }

    set(value)
    {
        this.textBox.value = value;
    }

    focus()
    {
        this.textBox.focus();
    }

    show()
    {
        const element = this.textBox.closest('.cmp-text');

        if (element)
            element.hidden = false;
    }

    hide()
    {
        const element = this.textBox.closest('.cmp-text');

        if (element)
            element.hidden = true;
    }
};
