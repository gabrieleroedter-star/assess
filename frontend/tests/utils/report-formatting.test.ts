import { describe, expect, it } from 'vitest'
import { adPersonamJudgement, buildExecutiveHeadline, buildReportLeadText, safeFilePart } from '../../app/utils/report-formatting'

describe('report formatting utilities', () => {
  it('creates safe file name parts', () => {
    expect(safeFilePart('P001 / XY: Head Sales')).toBe('p001-xy-head-sales')
    expect(safeFilePart('---')).toBe('case')
  })

  it('judges adPersonam deltas consistently', () => {
    expect(adPersonamJudgement({ area: 'Belastbarkeit', soll: 73, ist: 83 })).toBe('Uebertrifft')
    expect(adPersonamJudgement({ area: 'Sozialmotivation', soll: 87, ist: 80 })).toBe('Knapp unter')
    expect(adPersonamJudgement({ area: 'Mobilisierung', soll: 90, ist: 74 })).toBe('Kritische Luecke')
  })

  it('switches headline and lead text by report type', () => {
    expect(buildExecutiveHeadline('development', 'Ja, aber')).toContain('Entwicklungspotenzial')
    expect(buildExecutiveHeadline('selection', 'Nein')).toContain('nicht empfohlen')
    expect(buildReportLeadText('teamfit', 'P001', 'CEO')).toContain('Teampassung')
  })
})
