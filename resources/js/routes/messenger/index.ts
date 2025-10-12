import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Message\MessageController.php::showMessages
 * @see app/Http/Controllers/Auth/MessageController.php.php:31
 * @route '/messenger'
 */
export const showMessages = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showMessages.url(options),
    method: 'get',
})

showMessages.definition = {
    methods: ["get","head"],
    url: '/messenger',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Message\MessageController.php::showMessages
 * @see app/Http/Controllers/Auth/MessageController.php.php:31
 * @route '/messenger'
 */
showMessages.url = (options?: RouteQueryOptions) => {
    return showMessages.definition.url + queryParams(options)
}

showMessages.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showMessages.url(options),
    method: 'get',
})

showMessages.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showMessages.url(options),
    method: 'head',
})

const messagesForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: showMessages.url(options),
    method: 'post',
})


messagesForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: showMessages.url(options),
    method: 'post',
})

showMessages.form = messagesForm
const messenger = {
    store: Object.assign(showMessages, showMessages),
}

export default messenger
