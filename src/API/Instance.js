import apiFetch from '@wordpress/api-fetch';
import { addQueryArgs } from '@wordpress/url';

/**
 * REST namespace of the plugin.
 */
export const NAMESPACE = '/post-designer/v1/';

/**
 * Perform a GET request against the plugin's REST API.
 *
 * Uses apiFetch so the request goes to the site's real REST root (works with
 * WordPress in a sub-directory and with plain permalinks) and carries the
 * editor's REST nonce, which the endpoints require.
 *
 * @param {string} endpoint endpoint name, see EndPoints.js.
 * @param {Object} params   query params.
 * @return {Promise<any>} response body.
 */
export const request = (endpoint, params = {}) =>
	apiFetch({ path: addQueryArgs(`${NAMESPACE}${endpoint}`, params) });

export default request;
