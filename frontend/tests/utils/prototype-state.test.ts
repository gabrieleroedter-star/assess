import { describe, expect, it } from 'vitest'
import { buildPrototypeExportState, parsePrototypeExportState } from '../../app/utils/prototype-state'

describe('prototype state utilities', () => {
  it('exports only safe prototype configuration and report structure', () => {
    const state = buildPrototypeExportState({
      exportedAt: '2026-06-25T12:00:00.000Z',
      selectedBranding: 'slup',
      selectedReportType: 'selection',
      caseMeta: {
        title: 'Case 001',
        subjectKey: 'P001',
        role: 'CEO',
        organization: 'ORG001',
      },
      reportChapters: [
        { number: '01', title: 'Management Summary', purpose: 'Entscheidung', state: 'befuellt' },
      ],
    })

    const serialized = JSON.stringify(state)

    expect(state.note).toContain('excludes uploaded document contents')
    expect(serialized).not.toContain('anonymizationEntities')
    expect(serialized).not.toContain('anonymizationSourceText')
    expect(serialized).not.toContain('rawInputs')
    expect(serialized).not.toContain('files')
  })

  it('rejects invalid imported prototype state', () => {
    expect(parsePrototypeExportState({ version: 1, selectedBranding: 'unknown' })).toBeNull()
    expect(parsePrototypeExportState({ version: 2 })).toBeNull()
  })
})
