export interface ValidationRule {
  validator: (value: any) => boolean
  message: string
}

export interface ValidationRules {
  [key: string]: ValidationRule[]
}

export function validateForm(
  data: Record<string, any>,
  rules: ValidationRules,
): Record<string, string> {
  const errors: Record<string, string> = {}

  Object.keys(rules).forEach((field) => {
    const fieldRules = rules[field]
    const value = data[field]

    for (const rule of fieldRules) {
      if (!rule.validator(value)) {
        errors[field] = rule.message
        break
      }
    }
  })

  return errors
}

// Common validators
export const validators = {
  required: (message = 'Поле обязательно для заполнения'): ValidationRule => ({
    validator: (value) => value !== null && value !== undefined && value !== '',
    message,
  }),

  minLength: (min: number, message?: string): ValidationRule => ({
    validator: (value) => typeof value === 'string' && value.length >= min,
    message: message || `Минимальная длина: ${min} символов`,
  }),

  maxLength: (max: number, message?: string): ValidationRule => ({
    validator: (value) => typeof value === 'string' && value.length <= max,
    message: message || `Максимальная длина: ${max} символов`,
  }),

  isNumber: (message = 'Значение должно быть числом'): ValidationRule => ({
    validator: (value) => !isNaN(Number(value)),
    message,
  }),

  inRange: (min: number, max: number, message?: string): ValidationRule => ({
    validator: (value) => {
      const num = Number(value)
      return !isNaN(num) && num >= min && num <= max
    },
    message: message || `Значение должно быть от ${min} до ${max}`,
  }),

  latitude: (): ValidationRule => ({
    validator: (value) => {
      const num = Number(value)
      return !isNaN(num) && num >= -90 && num <= 90
    },
    message: 'Некорректная широта (от -90 до 90)',
  }),

  longitude: (): ValidationRule => ({
    validator: (value) => {
      const num = Number(value)
      return !isNaN(num) && num >= -180 && num <= 180
    },
    message: 'Некорректная долгота (от -180 до 180)',
  }),

  email: (message = 'Некорректный email'): ValidationRule => ({
    validator: (value) => {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      return emailRegex.test(value)
    },
    message,
  }),
}
