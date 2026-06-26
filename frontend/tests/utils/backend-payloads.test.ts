import { describe, expect, it } from 'vitest'
import { buildAssessmentInputPayloads, buildCasePayload } from '../../app/utils/backend-payloads'

describe('backend payload utilities', () => {
  it('maps case metadata into Laravel API field names', () => {
    expect(buildCasePayload({
      title: 'Case 001',
      subjectKey: 'P001 / XY',
      role: 'CEO',
      organization: 'ORG001',
    }, 'slup', 'selection')).toEqual({
      title: 'Case 001',
      subject_key: 'P001 / XY',
      role: 'CEO',
      organization: 'ORG001',
      branding: 'slup',
      report_type: 'selection',
    })
  })

  it('creates anonymized assessment input payloads and skips empty text', () => {
    const payloads = buildAssessmentInputPayloads({
      roleProfile: 'Zielrolle mit internationaler Steuerung',
      adPersonamSoll: 'Soll Belastbarkeit 80',
      adPersonamIst: 'Ist Belastbarkeit 83',
      hogan: '',
      bip: 'BIP Handlungsorientierung',
    })

    expect(payloads).toEqual([
      { kind: 'role_profile', text: 'Rollenprofil / Zielrolle:\nZielrolle mit internationaler Steuerung' },
      { kind: 'adpersonam', text: 'adPersonam Soll-Profil:\nSoll Belastbarkeit 80\n\nadPersonam Ist-Profil:\nIst Belastbarkeit 83' },
      { kind: 'bip', text: 'BIP:\nBIP Handlungsorientierung' },
    ])
  })
})
