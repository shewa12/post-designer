import { useEffect, useRef, useState } from "react";
import { request } from "../API/Instance";
import EndPoints from "../API/EndPoints";
import Select from "react-select";
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { store as coreDataStore } from "@wordpress/core-data";

const selectStyles = {
	menuPortal: (base) => ({
		...base,
		zIndex: 9999,
		border: 0,
	}),
};

const READ_MORE_DEBOUNCE = 600;

function usePostDesigner(attributes, setAttributes) {
	// Attributes
	const {
		postType,
		postPerPage,
		noPagination,
		order,
		orderBy,
		taxonomy,
		selectedTerms,
		authors,
		excerptLength,
		readMoreText,
	} = attributes;

	// States
	const [posts, setPosts] = useState([]);
	const [loading, setLoading] = useState(false);
	const [terms, setTerms] = useState([]);
	const [postAuthors, setPostAuthors] = useState([]);
	const [currentPage, setCurrentPageState] = useState(1);
	const [maxNumPages, setMaxNumPages] = useState(1);
	const [readMoreTextDraft, setReadMoreTextDraft] = useState(readMoreText);

	// Used to drop responses of outdated requests.
	const postsRequestId = useRef(0);
	const termsRequestId = useRef(0);
	const authorsRequestId = useRef(0);

	const setCurrentPage = (page) => {
		const pageNumber = parseInt(page, 10) || 1;
		setCurrentPageState(Math.min(Math.max(1, pageNumber), maxNumPages || 1));
	};

	const postTypes = useSelect((select) => {
		const types = select(coreDataStore).getPostTypes({
			per_page: -1,
		});

		return (types || [])
			.filter((type) => type.viewable === true && type.slug !== "attachment")
			.map((type) => ({
				value: type.slug,
				label: type.name,
			}));
	}, []);

	const taxonomies = useSelect(
		(select) => {
			if (!postType) return [];
			const list =
				select(coreDataStore).getTaxonomies({ type: postType, per_page: -1 }) ||
				[];

			return list.map((tax) => ({
				value: tax.slug,
				label: tax.name,
			}));
		},
		[postType]
	);

	/**
	 * Get post authors for the current post type
	 */
	const getPostAuthors = async () => {
		const requestId = ++authorsRequestId.current;
		try {
			const data = await request(EndPoints.getPostAuthors, {
				"post-type": postType,
			});
			if (requestId !== authorsRequestId.current) return;

			setPostAuthors(
				(Array.isArray(data) ? data : []).map((obj) => ({
					id: obj.id,
					display_name: obj.display_name,
					value: obj.id,
					label: obj.display_name,
				}))
			);
		} catch (error) {
			// eslint-disable-next-line no-console
			console.error(error.message || __("Failed to fetch authors", "post-designer"));
		}
	};

	/**
	 * Get posts
	 */
	const getPosts = async () => {
		const requestId = ++postsRequestId.current;
		setLoading(true);
		try {
			const authorIds = (authors || []).map((obj) => obj.id).join(",");
			const termIds = (selectedTerms || []).map((obj) => obj.term_id).join(",");

			const data = await request(EndPoints.getPosts, {
				"post-type": postType,
				authors: authorIds,
				taxonomy,
				terms: termIds,
				order,
				order_by: orderBy,
				no_pagination: noPagination ? "true" : "false",
				post_per_page: postPerPage,
				paged: currentPage,
				excerpt_length: excerptLength,
				read_more_text: readMoreText,
			});
			if (requestId !== postsRequestId.current) return;

			setPosts(Array.isArray(data.posts) ? data.posts : []);
			setMaxNumPages(Math.max(1, parseInt(data.max_num_pages, 10) || 1));
		} catch (error) {
			if (requestId !== postsRequestId.current) return;
			setPosts([]);
			setMaxNumPages(1);
			// eslint-disable-next-line no-console
			console.error(error.message || __("Failed to fetch posts", "post-designer"));
		} finally {
			if (requestId === postsRequestId.current) {
				setLoading(false);
			}
		}
	};

	const getTerms = async () => {
		const requestId = ++termsRequestId.current;
		if (!taxonomy) {
			setTerms([]);
			return;
		}
		try {
			const data = await request(EndPoints.getTerms, {
				"post-type": postType,
				taxonomy,
			});
			if (requestId !== termsRequestId.current) return;

			setTerms(
				(Array.isArray(data) ? data : []).map((obj) => ({
					term_id: obj.term_id,
					name: obj.name,
					value: obj.term_id,
					label: obj.name,
				}))
			);
		} catch (error) {
			// eslint-disable-next-line no-console
			console.error(error.message || __("Failed to fetch terms", "post-designer"));
		}
	};

	const termsTemplate = () => (
		<Select
			menuPortalTarget={document.body}
			styles={selectStyles}
			options={terms}
			isMulti
			isDisabled={!taxonomy}
			onChange={(value) => {
				setAttributes({ selectedTerms: value || [] });
				setCurrentPageState(1);
			}}
			value={selectedTerms}
		/>
	);

	const authorsTemplate = () => (
		<Select
			menuPortalTarget={document.body}
			styles={selectStyles}
			options={postAuthors}
			isMulti
			onChange={(value) => {
				setAttributes({ authors: value || [] });
				setCurrentPageState(1);
			}}
			value={authors}
		/>
	);

	// Manage attributes. Any change of the query goes back to page 1.
	const updatePostType = (value) => {
		// Taxonomy, terms and authors belong to the previous post type.
		setAttributes({
			postType: value,
			taxonomy: "",
			selectedTerms: [],
			authors: [],
		});
		setCurrentPageState(1);
	};

	const updatePostPerPage = (value) => {
		setAttributes({ postPerPage: String(Math.max(1, parseInt(value, 10) || 1)) });
		setCurrentPageState(1);
	};

	const toggleNoPagination = (state) => {
		setAttributes({ noPagination: state });
		setCurrentPageState(1);
	};

	const updateOrders = (selected) => {
		setAttributes({ order: selected });
		setCurrentPageState(1);
	};

	const updateOrdersBy = (selected) => {
		setAttributes({ orderBy: selected });
		setCurrentPageState(1);
	};

	const updateTaxonomy = (selected) => {
		setAttributes({ taxonomy: selected, selectedTerms: [] });
		setCurrentPageState(1);
	};

	const updateLayout = (selected) => {
		setAttributes({ layout: selected });
	};

	const updateColumnPerRow = (value) => {
		setAttributes({ columnPerRow: value });
	};

	const updateExcerptLength = (value) => {
		setAttributes({ excerptLength: value });
	};

	const updateReadMoreText = (value) => {
		setReadMoreTextDraft(value ?? "");
	};

	// Keep the draft in sync when the attribute changes elsewhere (undo/redo).
	useEffect(() => {
		setReadMoreTextDraft(readMoreText);
	}, [readMoreText]);

	// Debounce saving the read more text, so typing stays responsive.
	useEffect(() => {
		if (readMoreTextDraft === readMoreText) return undefined;
		const timer = setTimeout(() => {
			setAttributes({ readMoreText: readMoreTextDraft });
		}, READ_MORE_DEBOUNCE);
		return () => clearTimeout(timer);
	}, [readMoreTextDraft]);

	// Get posts whenever these args get update.
	useEffect(() => {
		getPosts();
	}, [
		postType,
		authors,
		selectedTerms,
		taxonomy,
		order,
		orderBy,
		noPagination,
		postPerPage,
		currentPage,
		excerptLength,
		readMoreText,
	]);

	// Get authors of the selected post type.
	useEffect(() => {
		getPostAuthors();
	}, [postType]);

	// Get terms of the selected taxonomy.
	useEffect(() => {
		getTerms();
	}, [postType, taxonomy]);

	return {
		loading,
		posts,
		taxonomies,
		postTypes,
		maxNumPages,
		currentPage,
		setCurrentPage,
		setPosts,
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
		updateExcerptLength,
		updateReadMoreText,
		readMoreTextDraft,
	};
}

export default usePostDesigner;
