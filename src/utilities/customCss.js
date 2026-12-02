/**
 * Give the block's "Additional CSS" (Advanced panel) enough weight in the editor.
 *
 * WordPress scopes block custom CSS as `:root :where(...)`, which has almost no
 * specificity, so it loses to the plugin's card rules. This re-applies it nested
 * under the block class plus a class repeated WEIGHT times. Mirrors
 * PostDesigner\Utilities\Utilities::custom_css_class() on the PHP side.
 */

const WEIGHT = 5;

/**
 * Small, stable string hash for the per-block class name.
 *
 * @param {string} value Text to hash.
 * @return {string} base-36 hash.
 */
const hash = (value) => {
	let result = 5381;
	for (let i = 0; i < value.length; i++) {
		result = ((result << 5) + result + value.charCodeAt(i)) | 0;
	}
	return (result >>> 0).toString(36);
};

/**
 * Whether the CSS is safe to wrap: no HTML markup, and braces that balance
 * without closing the wrapper early.
 *
 * @param {string} css Custom CSS.
 * @return {boolean} valid.
 */
const isWrappable = (css) => {
	if (/<\/?\w+/.test(css)) {
		return false;
	}
	let depth = 0;
	for (const char of css) {
		if (char === '{') {
			depth++;
		} else if (char === '}' && --depth < 0) {
			return false;
		}
	}
	return depth === 0;
};

/**
 * Class and stylesheet for a block's custom CSS.
 *
 * @param {string} prefix     list | carousel.
 * @param {Object} attributes Block attributes.
 * @return {{className: string, css: string}} empty strings when there is none.
 */
const getCustomCss = (prefix, attributes) => {
	const css = attributes?.style?.css;
	if (typeof css !== 'string' || !css.trim() || !isWrappable(css)) {
		return { className: '', css: '' };
	}

	const className = `pd-css-${hash(`${prefix}|${css.trim()}`)}`;
	const selector = `.wp-block-post-designer-${prefix}${`.${className}`.repeat(WEIGHT)}`;

	return { className, css: `${selector}{${css.trim()}}` };
};

export default getCustomCss;
