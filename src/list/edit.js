import { __ } from "@wordpress/i18n";
import { useBlockProps, InspectorControls } from "@wordpress/block-editor";

import {
	Panel,
	PanelBody,
	__experimentalNumberControl as NumberControl,
	ToggleControl,
	RadioControl,
	SelectControl,
	__experimentalText as Text,
	__experimentalDivider as Divider,
	ColorPalette,
	BaseControl,
	RangeControl,
	TextControl,
	__experimentalBoxControl as BoxControl,
	__experimentalInputControl as InputControl,
	__experimentalBorderBoxControl as BorderBoxControl,
} from "@wordpress/components";

// Custom components
import PostCard from "../components/PostCard";
import PostPlaceholder from "../components/Placeholder";

// Utilities
import defaultOrders, {
	showColumnPerRow,
	defaultOrderBy,
	layouts,
} from "../utilities/Utilities";

// Custom hooks
import usePostDesigner from "../hooks/usePostDesigner";
import Pagination from "../components/Pagination";
import NotFound from "../components/NotFound";
import buildStyleVars from "../utilities/styleVars";
import getCustomCss from "../utilities/customCss";

export default function Edit({ attributes, setAttributes }) {

	// States
	const customCss = getCustomCss("list", attributes);
	const blockProps = useBlockProps({
		className: customCss.className || undefined,
		style: buildStyleVars("list", attributes),
	});

	// Attributes from hook
	const {
		postTypes,
		taxonomies,
		posts,
		maxNumPages,
		currentPage,
		setCurrentPage,
		updatePostType,
		termsTemplate,
		authorsTemplate,
		updatePostPerPage,
		updateOrders,
		updateOrdersBy,
		toggleNoPagination,
		updateTaxonomy,
		updateLayout,
		updateColumnPerRow,
		updateReadMoreText,
		readMoreTextDraft,
		loading,
	} = usePostDesigner(attributes, setAttributes);

	// Attributes
	const {
		postType,
		postPerPage,
		noPagination,
		order,
		orderBy,
		taxonomy,
		terms,
		authors,
		postAuthors,
		dateFrom,
		dateTo,
		layout,
		columnPerRow,
	} = attributes;

	const renderPostList = () => {
		if (posts.length) {
			return posts.map((post) => {
				return <PostCard key={post.ID} post={post} attributes={attributes} />;
			});
		} else {
			return <NotFound text={__("No posts found", "post-designer")}></NotFound>;
		}
	};



	return (
		<div {...blockProps}>
			{customCss.css ? <style>{customCss.css}</style> : null}
			<InspectorControls key={"settings"}>
				<Panel>
					<PanelBody title={__("General", "post-designer")} initialOpen={true}>
						<SelectControl
							label={__("Post Type", "post-designer")}
							value={postType}
							options={postTypes}
							onChange={updatePostType}
						/>
						<Divider></Divider>
						<SelectControl
							label={__("Layouts", "post-designer")}
							value={layout}
							options={layouts}
							onChange={updateLayout}
						/>
						<Divider></Divider>
						<SelectControl
							label={__("Column per Row", "post-designer")}
							value={columnPerRow}
							options={showColumnPerRow}
							onChange={updateColumnPerRow}
						/>
					</PanelBody>
				</Panel>

				<Panel>
					<PanelBody title={__("Query", "post-designer")} initialOpen={false}>
						<label className="pd-gb-label">
							{__("Authors", "post-designer")}
						</label>
						{authorsTemplate()}
						<Divider></Divider>
						<SelectControl
							label={__("Taxonomy", "post-designer")}
							value={taxonomy}
							options={[
								{ value: "", label: __("— None —", "post-designer") },
								...(taxonomies || []),
							]}
							onChange={updateTaxonomy}
						/>
						<Divider></Divider>
						<label className="pd-gb-label">{__("Term", "post-designer")}</label>
						{termsTemplate()}

						<Divider></Divider>
						{/* sorting */}
						<RadioControl
							label={__("Order By", "post-designer")}
							selected={orderBy}
							options={defaultOrderBy}
							onChange={updateOrdersBy}
						/>
						<Divider></Divider>
						<RadioControl
							label={__("Order", "post-designer")}
							selected={order}
							options={defaultOrders}
							onChange={updateOrders}
						/>
					</PanelBody>
				</Panel>

				<Panel>
					<PanelBody
						title={__("Pagination", "post-designer")}
						initialOpen={false}
					>
						<NumberControl
							isShiftStepEnabled={true}
							onChange={updatePostPerPage}
							shiftStep={1}
							value={postPerPage}
							label={__("Posts per page", "post-designer")}
							labelPosition={"top"}
						/>
						<Divider />
						<ToggleControl
							label={__("No Pagination", "post-designer")}
							help={__(
								"On only if you want to display all posts together",
								"post-designer"
							)}
							checked={noPagination}
							onChange={toggleNoPagination}
						/>
					</PanelBody>
				</Panel>

				{/* style controls */}
				<Panel>
					<PanelBody initialOpen={false} title={__("Card", "post-designer")}>
						<BaseControl label={__("Background Color", "post-designer")}>
							<ColorPalette
								value={attributes.cardBackgroundColor}
								onChange={(color) => {
									setAttributes({ cardBackgroundColor: color });
								}}
							/>
						</BaseControl>

						<Divider />

						<RangeControl
							initialPosition={attributes.cardBorder}
							label={__("Border", "post-designer")}
							max={100}
							min={0}
							onChange={(value) => {
								setAttributes({ cardBorder: value });
							}}
						/>

						<Divider />

						<RangeControl
							initialPosition={attributes.cardBorderRadius}
							label={__("Border Radius", "post-designer")}
							max={100}
							min={0}
							onChange={(value) => {
								setAttributes({ cardBorderRadius: value });
							}}
						/>
					</PanelBody>
				</Panel>

				<Panel>
					<PanelBody
						initialOpen={false}
						title={__("Thumbnail", "post-designer")}
					>
						<ToggleControl
							checked={attributes.showThumbnail}
							label={__("Show Thumbnail", "post-designer")}
							onChange={(value) => {
								setAttributes({ showThumbnail: value });
							}}
						/>
					</PanelBody>
				</Panel>

				<Panel>
					<PanelBody title={__("Title", "post-designer")} initialOpen={false}>
						<ToggleControl
							checked={attributes.showTitle}
							label={__("Show", "post-designer")}
							onChange={(value) => {
								setAttributes({ showTitle: value });
							}}
						/>

						<Divider />

						<BaseControl label={__("Color", "post-designer")}>
							<ColorPalette
								value={attributes.titleColor}
								onChange={(value) => {
									setAttributes({ titleColor: value });
								}}
							/>
						</BaseControl>

						<Divider />

						<RangeControl
							initialPosition={attributes.titleFontSize}
							label={__("Font Size", "post-designer")}
							max={100}
							min={0}
							onChange={(value) => {
								setAttributes({ titleFontSize: value });
							}}
						/>

						<Divider />

						<BoxControl
							values={attributes.titlePadding}
							onChange={(nextValues) => {

								setAttributes({ titlePadding: nextValues });
							}}
						/>
					</PanelBody>
				</Panel>

				<Panel>
					<PanelBody title={__("Meta", "post-designer")} initialOpen={false}>
						<ToggleControl
							label={__("Show Meta", "post-designer")}
							help={__("Show post meta", "post-designer")}
							checked={attributes.showMeta}
							onChange={(value) => {
								setAttributes({ showMeta: value });
							}}
						/>

						{attributes.showMeta ? (
							<div>
								<BaseControl label={__("Label Color", "post-designer")}>
									<ColorPalette
										value={attributes.metaKeyColor}
										onChange={(value) => {
											setAttributes({ metaKeyColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.metaKeyFontSize}
									label={__("Label Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ metaKeyFontSize: value });
									}}
								/>

								<Divider />

								<BaseControl label={__("Value Color", "post-designer")}>
									<ColorPalette
										value={attributes.metaValueColor}
										onChange={(value) => {
											setAttributes({ metaValueColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.metaValueFontSize}
									label={__("Value Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ metaValueFontSize: value });
									}}
								/>
							</div>
						) : (
							""
						)}
					</PanelBody>
				</Panel>

				{/* Category panel  */}
				<Panel>
					<PanelBody
						title={__("Category", "post-designer")}
						initialOpen={false}
					>
						<ToggleControl
							label={__("Show Category", "post-designer")}
							checked={attributes.showCategory}
							onChange={(value) => {
								setAttributes({ showCategory: value });
							}}
						/>

						{attributes.showCategory ? (
							<div>
								<BaseControl label={__("Label Color", "post-designer")}>
									<ColorPalette
										value={attributes.categoryLabelColor}
										onChange={(value) => {
											setAttributes({ categoryLabelColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.categoryLabelFontSize}
									label={__("Label Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ categoryLabelFontSize: value });
									}}
								/>

								<Divider />

								<BaseControl label={__("Category Color", "post-designer")}>
									<ColorPalette
										value={attributes.categoryValueColor}
										onChange={(value) => {
											setAttributes({ categoryValueColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.categoryValueFontSize}
									label={__("Category Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ categoryValueFontSize: value });
									}}
								/>
							</div>
						) : (
							""
						)}
					</PanelBody>
				</Panel>

				{/* Excerpt panel  */}
				<Panel>
					<PanelBody title={__("Excerpt", "post-designer")} initialOpen={false}>
						<ToggleControl
							label={__("Show Excerpt", "post-designer")}
							checked={attributes.showExcerpt}
							onChange={(value) => {
								setAttributes({ showExcerpt: value });
							}}
						/>

						{attributes.showExcerpt ? (
							<div>
								<RangeControl
									initialPosition={attributes.excerptLength}
									label={__("Length", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ excerptLength: value });
									}}
								/>

								<BaseControl label={__("Color", "post-designer")}>
									<ColorPalette
										value={attributes.excerptColor}
										onChange={(value) => {
											setAttributes({ excerptColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.excerptFontSize}
									label={__("Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ excerptFontSize: value });
									}}
								/>

								<Divider />

								<InputControl
									label={__("Read More Text", "post-designer")}
									value={readMoreTextDraft}
									onChange={updateReadMoreText}
								/>

								<BaseControl label={__("Read More Color", "post-designer")}>
									<ColorPalette
										value={attributes.readMoreColor}
										onChange={(value) => {
											setAttributes({ readMoreColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.readMoreFontSize}
									label={__("Read More Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ readMoreFontSize: value });
									}}
								/>
							</div>
						) : (
							""
						)}
					</PanelBody>
				</Panel>

				{/* Author panel  */}
				<Panel>
					<PanelBody title={__("Author", "post-designer")} initialOpen={false}>
						<ToggleControl
							label={__("Show Avatar", "post-designer")}
							checked={attributes.showAvatar}
							onChange={(value) => {
								setAttributes({ showAvatar: value });
							}}
						/>

						{attributes.showAvatar ? (
							<div>
								<RangeControl
									initialPosition={attributes.avatarSize}
									label={__("Avatar Size", "post-designer")}
									max={500}
									min={10}
									onChange={(value) => {
										setAttributes({ avatarSize: value });
									}}
								/>

								<BorderBoxControl
									label={__("Borders", "post-designer")}
									onChange={(value) => {
										setAttributes({ avatarBorder: value });
									}}
									value={attributes.avatarBorder}
								/>

								<RangeControl
									initialPosition={attributes.avatarBorderRadius}
									label={__("Border Radius (%)", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ avatarBorderRadius: value });
									}}
								/>
							</div>
						) : (
							""
						)}

						<Divider />

						<ToggleControl
							label={__("Show Name", "post-designer")}
							checked={attributes.showAuthor}
							onChange={(value) => {
								setAttributes({ showAuthor: value });
							}}
						/>

						{attributes.showAuthor ? (
							<div>
								<BaseControl label={__("Name Color", "post-designer")}>
									<ColorPalette
										value={attributes.authorNameColor}
										onChange={(value) => {
											setAttributes({ authorNameColor: value });
										}}
									/>
								</BaseControl>

								<RangeControl
									initialPosition={attributes.authorNameFontSize}
									label={__("Name Font Size", "post-designer")}
									max={100}
									min={0}
									onChange={(value) => {
										setAttributes({ authorNameFontSize: value });
									}}
								/>

								<TextControl
									label={__("Label Text", "post-designer")}
									help={__("Shown before the author name. Leave empty to use \"By\".", "post-designer")}
									value={attributes.authorLabelText}
									placeholder={__("By ", "post-designer").trim()}
									onChange={(value) => {
										setAttributes({ authorLabelText: value });
									}}
								/>

								<BaseControl label={__("Label Color", "post-designer")}>
									<ColorPalette
										value={attributes.authorLabelColor}
										onChange={(value) => {
											setAttributes({ authorLabelColor: value || "" });
										}}
									/>
								</BaseControl>

								<RangeControl
									value={attributes.authorLabelFontSize}
									label={__("Label Font Size", "post-designer")}
									help={__("Size of the \"By\" text before the author name.", "post-designer")}
									max={100}
									min={8}
									onChange={(value) => {
										setAttributes({ authorLabelFontSize: value });
									}}
								/>
							</div>
						) : (
							""
						)}
					</PanelBody>
				</Panel>
			</InspectorControls>
			{loading ? (
				<PostPlaceholder />
			) : (
				<>
					<div
						className={`pd-card-row ${
							posts.length ? `pd-${columnPerRow}-col` : ""
						}`}
					>
						{renderPostList()}
					</div>

					<Pagination
						pages={maxNumPages}
						currentPage={currentPage}
						setCurrentPage={setCurrentPage}
					/>
				</>
			)}
		</div>
	);
}
