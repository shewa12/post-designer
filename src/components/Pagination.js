import { __ } from '@wordpress/i18n';
import "../scss/pagination.scss";

const Pagination = ({ pages, currentPage, setCurrentPage }) => {
	const total = parseInt(pages, 10) || 1;
	const current = parseInt(currentPage, 10) || 1;

	if (total <= 1) {
		return null;
	}

	const goTo = (event, page) => {
		event.preventDefault();
		if (page < 1 || page > total || page === current) {
			return;
		}
		setCurrentPage(page);
	};

	const pageMarkups = [];
	for (let i = 1; i <= total; i++) {
		pageMarkups.push(
			i === current ? (
				<span key={i} className="page-numbers current" aria-current="page">
					{i}
				</span>
			) : (
				<a key={i} href="#" className="page-numbers" onClick={(e) => goTo(e, i)}>
					{i}
				</a>
			)
		);
	}

	return (
		<div className="pd-pagination">
			{current > 1 ? (
				<a href="#" className="prev page-numbers" onClick={(e) => goTo(e, current - 1)}>
					{__('« Previous', 'post-designer')}
				</a>
			) : null}
			{pageMarkups}
			{current < total ? (
				<a href="#" className="next page-numbers" onClick={(e) => goTo(e, current + 1)}>
					{__('Next »', 'post-designer')}
				</a>
			) : null}
		</div>
	);
};
export default Pagination;
