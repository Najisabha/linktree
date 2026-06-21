document.addEventListener('alpine:init', () => {
    Alpine.data('pageEditor', (config) => ({
        title: config.title ?? '',
        bio: config.bio ?? '',
        coverType: config.coverType ?? 'color',
        coverColor: config.coverColor ?? '#6366f1',
        gradientColor1: config.gradientColor1 ?? '#667eea',
        gradientColor2: config.gradientColor2 ?? '#764ba2',
        gradientDirection: config.gradientDirection ?? 'to-br',
        directions: config.directions ?? {},
        backgroundColor: config.backgroundColor ?? '#ffffff',
        buttonColor: config.buttonColor ?? '#000000',
        textColor: config.textColor ?? '#000000',
        textSize: config.textSize ?? 16,
        textStyle: config.textStyle ?? 'cairo',
        textBold: config.textBold ?? false,
        avatarUrl: config.avatarUrl ?? null,
        avatarSize: config.avatarSize ?? 96,
        avatarSizeMin: 48,
        avatarSizeMax: 320,
        avatarSizeStep: 8,
        coverImageUrl: config.coverImageUrl ?? null,
        coverVideoUrl: config.coverVideoUrl ?? null,
        fontStacks: config.fontStacks ?? {},
        links: config.links ?? [],

        gradientPreview() {
            const dir = this.directions[this.gradientDirection] || 'to bottom right';

            return `linear-gradient(${dir}, ${this.gradientColor1} 0%, ${this.gradientColor2} 100%)`;
        },

        coverStyle() {
            if (this.coverType === 'color') {
                return { background: this.coverColor };
            }

            if (this.coverType === 'gradient') {
                return { background: this.gradientPreview() };
            }

            if (this.coverType === 'image' && this.coverImageUrl) {
                return {
                    backgroundImage: `url(${this.coverImageUrl})`,
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                };
            }

            return { background: this.backgroundColor };
        },

        previewFontFamily() {
            return this.fontStacks[this.textStyle] || this.textStyle;
        },

        previewLinks() {
            const active = this.links.filter((link) => link.is_active);

            if (active.length > 0) {
                return active;
            }

            return [
                { title: 'رابط تجريبي ١', preset: 'instagram' },
                { title: 'رابط تجريبي ٢', preset: 'whatsapp' },
            ];
        },

        linkStyle(link) {
            return {
                backgroundColor: link.button_color || this.buttonColor,
                color: link.text_color || this.textColor,
                fontFamily: link.text_style ? (this.fontStacks[link.text_style] || link.text_style) : this.previewFontFamily(),
            };
        },

        previewFile(event, target) {
            const file = event.target.files?.[0];

            if (! file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = (loadEvent) => {
                this[target] = loadEvent.target?.result ?? null;
            };
            reader.readAsDataURL(file);
        },

        incrementAvatarSize() {
            this.avatarSize = Math.min(this.avatarSizeMax, this.avatarSize + this.avatarSizeStep);
        },

        decrementAvatarSize() {
            this.avatarSize = Math.max(this.avatarSizeMin, this.avatarSize - this.avatarSizeStep);
        },
    }));

    Alpine.data('linkCard', (config) => ({
        expanded: false,
        title: config.title ?? '',
        buttonColor: config.buttonColor ?? '#000000',
        textColor: config.textColor ?? '#ffffff',
        defaultButtonColor: config.defaultButtonColor ?? '#000000',
        defaultTextColor: config.defaultTextColor ?? '#ffffff',
        customize: config.hasCustom ?? false,

        previewButtonColor() {
            return this.customize ? this.buttonColor : this.defaultButtonColor;
        },

        previewTextColor() {
            return this.customize ? this.textColor : this.defaultTextColor;
        },

        syncFromForm(event) {
            const target = event.target;

            if (! target?.name) {
                return;
            }

            if (target.name === 'title') {
                this.title = target.value;
            }

            if (target.name === 'button_color') {
                this.buttonColor = target.value;
            }

            if (target.name === 'text_color') {
                this.textColor = target.value;
            }

            if (target.name === 'customize_appearance') {
                this.customize = target.checked;
            }
        },
    }));
});
