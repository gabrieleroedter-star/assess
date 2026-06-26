import type { AnonymizationEntity, CaseMeta } from '../shared/types/prototype'

export function anonymizeText(sourceText: string, entities: AnonymizationEntity[]) {
  return entities
    .filter(entity => entity.original.trim() && entity.replacement.trim())
    .reduce((text, entity) => {
      return text.replaceAll(entity.original, entity.replacement)
    }, sourceText)
}

export function buildAnonymizationKeyMarkdown(caseMeta: CaseMeta, entities: AnonymizationEntity[]) {
  const rows = entities
    .filter(entity => entity.original.trim() || entity.replacement.trim())
    .map(entity => `| ${entity.type} | ${entity.original || '-'} | ${entity.replacement || '-'} | ${entity.note || '-'} |`)
    .join('\n')

  return [
    '# Privater Anonymisierungsschluessel',
    '',
    `Case: ${caseMeta.title}`,
    `Profilschluessel: ${caseMeta.subjectKey}`,
    '',
    'Diese Datei enthaelt identifizierende Originaldaten. Getrennt vom anonymisierten Bericht speichern.',
    '',
    '| Typ | Original | Platzhalter | Notiz |',
    '|---|---|---|---|',
    rows || '| - | - | - | - |',
    '',
  ].join('\n')
}
