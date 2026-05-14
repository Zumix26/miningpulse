/**
 * Helper types for working with generated API types
 * These helpers extract types from the OpenAPI paths and components
 */

import type { paths, components } from './api.types'

/**
 * Extract the response type for a GET endpoint
 */
export type ApiGetResponse<Path extends keyof paths> = paths[Path] extends {
  get: {
    responses: {
      200: {
        content: {
          'application/json': infer T
        }
      }
    }
  }
}
  ? T
  : never

/**
 * Extract the request body type for a POST endpoint
 */
export type ApiPostRequest<Path extends keyof paths> = paths[Path] extends {
  post: {
    requestBody: {
      content: {
        'application/json': infer T
      }
    }
  }
}
  ? T
  : never

/**
 * Extract the response type for a POST endpoint
 */
export type ApiPostResponse<Path extends keyof paths> = paths[Path] extends {
  post: {
    responses: {
      200: {
        content: {
          'application/json': infer T
        }
      }
    }
  }
}
  ? T
  : never

/**
 * Extract the request body type for a PUT endpoint
 */
export type ApiPutRequest<Path extends keyof paths> = paths[Path] extends {
  put: {
    requestBody: {
      content: {
        'application/json': infer T
      }
    }
  }
}
  ? T
  : never

/**
 * Extract the response type for a PUT endpoint
 */
export type ApiPutResponse<Path extends keyof paths> = paths[Path] extends {
  put: {
    responses: {
      200: {
        content: {
          'application/json': infer T
        }
      }
    }
  }
}
  ? T
  : never

/**
 * Extract path parameters type
 */
export type ApiPathParams<Path extends keyof paths> = paths[Path] extends {
  parameters: {
    path: infer T
  }
}
  ? T
  : never

/**
 * Re-export commonly used schema types for convenience
 */
export type Customer = components['schemas']['CustomerResource']
export type CustomerWithFacilities = components['schemas']['CustomerWithFacilitiesResource']
export type CreateCustomerDto = components['schemas']['CreateCustomerRequest']
export type UpdateCustomerDto = components['schemas']['UpdateCustomerRequest']

export type Facility = components['schemas']['FacilityResource']
export type FacilityWithGateways = components['schemas']['FacilityWithGatewaysResource']
export type CreateFacilityDto = components['schemas']['CreateFacilityRequest']
export type UpdateFacilityDto = components['schemas']['UpdateFacilityRequest']

export type Gateway = components['schemas']['GatewayResource']
export type CreateGatewayDto = components['schemas']['CreateGatewayRequest']
// export type UpdateGatewayDto = components['schemas']['UpdateGatewayRequest']

export type Trap = components['schemas']['TrapResource']
export type CreateTrapDto = components['schemas']['CreateTrapRequest']
// export type UpdateTrapDto = components['schemas']['UpdateTrapRequest']

export type Event = components['schemas']['TrapEventResource']
export type CreateEventDto = components['schemas']['RegisterTrapEventRequest']
