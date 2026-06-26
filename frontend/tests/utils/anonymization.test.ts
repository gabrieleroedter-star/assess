import { describe, expect, it } from 'vitest'
import type { AnonymizationEntity, CaseMeta } from '../../app/shared/types/prototype'
import { anonymizeText, buildAnonymizationKeyMarkdown } from '../../app/utils/anonymization'

describe('anonymization utilities', () => {
  it('replaces all configured original values with their placeholders', () => {
    const entities: AnonymizationEntity[] = [
      { id: 1, type: 'person', original: 'Maria Muster', replacement: 'P001', note: '' },
      { id: 2, type: 'organization', original: 'Beispiel AG', replacement: 'ORG001', note: '' },
    ]

    const result = anonymizeText('Maria Muster arbeitet bei Beispiel AG. Maria Muster fuehrt Vertrieb.', entities)

    expect(result).toBe('P001 arbeitet bei ORG001. P001 fuehrt Vertrieb.')
    expect(result).not.toContain('Maria Muster')
    expect(result).not.toContain('Beispiel AG')
  })

  it('builds a private key file that keeps originals separate from the report', () => {
    const caseMeta: CaseMeta = {
      title: 'Case 001',
      subjectKey: 'P001',
      role: 'CFO',
      organization: 'ORG001',
    }

    const markdown = buildAnonymizationKeyMarkdown(caseMeta, [
      { id: 1, type: 'person', original: 'Maria Muster', replacement: 'P001', note: 'Kandidatin' },
    ])

    expect(markdown).toContain('# Privater Anonymisierungsschluessel')
    expect(markdown).toContain('| person | Maria Muster | P001 | Kandidatin |')
  })
})
