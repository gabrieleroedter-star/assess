import {
  createError,
  getMethod,
  getQuery,
  getRequestHeaders,
  readRawBody,
  setResponseStatus,
} from 'h3'

export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()
  const path = event.context.params?.path
  const pathPart = Array.isArray(path) ? path.join('/') : path

  if (!pathPart) {
    throw createError({
      statusCode: 404,
      statusMessage: 'API path missing',
    })
  }

  const method = getMethod(event)
  const incomingHeaders = getRequestHeaders(event)
  const headers = new Headers()

  for (const [key, value] of Object.entries(incomingHeaders)) {
    if (value && !['host', 'connection', 'content-length', 'x-internal-api-key'].includes(key.toLowerCase())) {
      headers.set(key, value)
    }
  }

  if (typeof config.internalApiKey === 'string' && config.internalApiKey !== '') {
    headers.set('X-Internal-Api-Key', config.internalApiKey)
  }

  const response = await $fetch.raw(`${config.laravelApiBase}/${pathPart}`, {
    method,
    query: getQuery(event),
    headers,
    body: ['GET', 'HEAD'].includes(method) ? undefined : await readRawBody(event),
    ignoreResponseError: true,
  })

  setResponseStatus(event, response.status)

  return response._data
})
