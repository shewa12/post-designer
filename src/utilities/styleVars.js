/**
 * Build the CSS custom properties for a block from its attributes.
 *
 * The variables are applied to the block wrapper (not :root) so that
 * several blocks on the same page keep their own styles. Mirrors
 * PostDesigner\Utilities\Utilities::style_vars() on the PHP side.
 */

const sides = ['top', 'right', 'bottom', 'left'];

const borderSide = (side) => {
	if (!side || !side.width) {
		return 'none';
	}
	return [side.width, side.style || 'solid', side.color || '']
		.join(' ')
		.trim();
};

/**
 * Convert a BorderBoxControl value (linked or split) into 4 border shorthands.
 *
 * @param {Object} border border value.
 * @return {Object} { top, right, bottom, left }
 */
export const prepareAvatarBorder = (border = {}) => {
	const isSplit = sides.some((side) => border && border[side]);
	const result = {};
	sides.forEach((side) => {
		result[side] = borderSide(isSplit ? border[side] : border);
	});
	return result;
};

/**
 * Convert a BoxControl value into a CSS padding shorthand.
 *
 * @param {Object} padding box value.
 * @return {string} padding shorthand.
 */
export const paddingToCss = (padding = {}) =>
	sides.map((side) => (padding && padding[side]) || '0px').join(' ');

const px = (value) => (value === undefined || value === '' ? undefined : `${value}px`);

/**
 * Build style object with CSS variables.
 *
 * @param {string} prefix     list | carousel.
 * @param {Object} attributes block attributes.
 * @return {Object} style object.
 */
const buildStyleVars = (prefix, attributes) => {
	const border = prepareAvatarBorder(attributes.avatarBorder);
	const vars = {
		'card-background-color': attributes.cardBackgroundColor,
		'card-border': px(attributes.cardBorder),
		'card-border-radius': px(attributes.cardBorderRadius),
		'title-color': attributes.titleColor,
		'title-padding': paddingToCss(attributes.titlePadding),
		'title-font-size': px(attributes.titleFontSize),
		'meta-key-color': attributes.metaKeyColor,
		'meta-key-font-size': px(attributes.metaKeyFontSize),
		'meta-value-color': attributes.metaValueColor,
		'meta-value-font-size': px(attributes.metaValueFontSize),
		'category-label-color': attributes.categoryLabelColor,
		'category-label-font-size': px(attributes.categoryLabelFontSize),
		'category-value-color': attributes.categoryValueColor,
		'category-value-font-size': px(attributes.categoryValueFontSize),
		'excerpt-color': attributes.excerptColor,
		'excerpt-font-size': px(attributes.excerptFontSize),
		'read-more-color': attributes.readMoreColor,
		'read-more-font-size': px(attributes.readMoreFontSize),
		'avatar-size': px(attributes.avatarSize),
		'avatar-border-top': border.top,
		'avatar-border-right': border.right,
		'avatar-border-bottom': border.bottom,
		'avatar-border-left': border.left,
		'avatar-border-radius':
			attributes.avatarBorderRadius === undefined
				? undefined
				: `${attributes.avatarBorderRadius}%`,
		'author-name-color': attributes.authorNameColor,
		'author-name-font-size': px(attributes.authorNameFontSize),
		'author-label-color': attributes.authorLabelColor,
		'author-label-font-size': px(attributes.authorLabelFontSize),
	};

	const style = {};
	Object.keys(vars).forEach((key) => {
		if (vars[key] !== undefined && vars[key] !== '') {
			style[`--pd-${prefix}-${key}`] = vars[key];
		}
	});
	return style;
};

export default buildStyleVars;
