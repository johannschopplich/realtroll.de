import {
  Body,
  Button,
  Column,
  Container,
  Head,
  Html,
  Img,
  Link,
  Preview,
  Row,
  Text,
} from '@react-email/components'
import { If } from './components/If'

const logoUrl = 'https://realtroll.de/assets/img/icons/favicon-48.png'

const fontFamily =
  "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif"

// The website's tokens as hex, since mail clients drop `oklch()`.
const color = {
  background: '#f7f5f2',
  primary: '#975529', // `--un-color-primary`
  primaryDark: '#5d2f0e', // `--un-color-primary-700`
  text: '#1c1917', // stone-900
  muted: '#57534d', // stone-600
  border: '#d6d3d1', // stone-300
}

// The sanitized comment markup carries neither classes nor inline styles. The
// `Column` cells take the mobile padding because `Row` and `Section` would
// apply it on top of the cell's own.
const css = `
.comment p, .comment ul, .comment ol, .comment blockquote, .comment pre { margin: 0 0 1em; }
.comment > :last-child, .comment blockquote > :last-child { margin-bottom: 0 !important; }
.comment p { white-space: pre-line; }
.comment pre { white-space: pre-wrap; }
.comment ul, .comment ol { padding-left: 1.4em; }
.comment li { margin-bottom: 0.35em; }
.comment blockquote { padding-left: 1em; border-left: 3px solid ${color.border}; font-style: italic; }
.comment a { color: inherit; text-decoration: underline; }
@media (max-width: 600px) {
  .panel { padding: 32px 24px !important; }
}
`

export const CommentNotificationEmailProps = [
  'name',
  'articleTitle',
  'preview',
  'html',
  'moderateUrl',
  'viewUrl',
  'parentName',
  'parentHtml',
] as const

type Props = Record<(typeof CommentNotificationEmailProps)[number], string>

export function CommentNotificationEmail({
  name,
  articleTitle,
  preview,
  html,
  moderateUrl,
  viewUrl,
  parentName,
  parentHtml,
}: Props) {
  return (
    <Html lang="de">
      <Head>
        <style dangerouslySetInnerHTML={{ __html: css }} />
      </Head>
      {/* Preheader: the inbox line previews the actual comment, not the subject. */}
      <Preview>{preview}</Preview>
      <Body style={{ margin: 0, backgroundColor: '#ffffff' }}>
        <Container
          style={{
            maxWidth: '640px',
            margin: '0 auto',
            padding: '20px 12px 32px',
            fontFamily,
            color: color.text,
          }}
        >
          <Row>
            <Column style={{ padding: '0 0 14px 16px' }}>
              <Img
                src={logoUrl}
                width={24}
                height={24}
                alt="realtroll.de"
                style={{ display: 'block' }}
              />
            </Column>
            <Column align="right" style={{ padding: '0 16px 14px 0' }}>
              <Text style={{ margin: 0, fontSize: '13px', color: color.muted }}>Kommentare</Text>
            </Column>
          </Row>

          <Row>
            <Column
              className="panel"
              style={{ padding: '48px 40px', backgroundColor: color.background }}
            >
              <Text
                style={{
                  margin: 0,
                  fontSize: '28px',
                  fontWeight: 600,
                  lineHeight: '1.25',
                  letterSpacing: '-0.01em',
                  wordBreak: 'break-word',
                }}
              >
                {name} hat{' '}
                <If name="parentName" value={parentName} otherwise="kommentiert">
                  geantwortet
                </If>
              </Text>
              <Text
                style={{
                  margin: '8px 0 0',
                  fontSize: '15px',
                  lineHeight: '1.5',
                  color: color.muted,
                }}
              >
                zu „{articleTitle}“
              </Text>

              <div
                className="comment"
                style={{
                  marginTop: '28px',
                  fontSize: '16px',
                  lineHeight: '1.6',
                  wordBreak: 'break-word',
                }}
                dangerouslySetInnerHTML={{ __html: html }}
              />

              <div style={{ marginTop: '32px' }}>
                <Button
                  href={viewUrl}
                  style={{
                    marginRight: '20px',
                    padding: '12px 18px',
                    backgroundColor: color.primary,
                    border: `2px solid ${color.primaryDark}`,
                    color: '#ffffff',
                    fontSize: '15px',
                    fontWeight: 600,
                    verticalAlign: 'middle',
                  }}
                >
                  Im Artikel ansehen
                </Button>
                <Link
                  href={moderateUrl}
                  style={{
                    display: 'inline-block',
                    padding: '12px 0',
                    fontSize: '15px',
                    color: color.muted,
                    textDecoration: 'underline',
                    verticalAlign: 'middle',
                  }}
                >
                  Im Panel moderieren
                </Link>
              </div>

              {/* Below the actions, so a long parent never pushes them down. */}
              <If name="parentName" value={parentName}>
                <div
                  style={{
                    marginTop: '36px',
                    paddingTop: '24px',
                    borderTop: `1px solid ${color.border}`,
                    fontSize: '14px',
                    lineHeight: '1.6',
                    wordBreak: 'break-word',
                    color: color.muted,
                  }}
                >
                  <Text
                    style={{
                      margin: '0 0 6px',
                      fontSize: '14px',
                      fontWeight: 600,
                      lineHeight: '1.6',
                    }}
                  >
                    {parentName} schrieb zuvor:
                  </Text>
                  <div className="comment" dangerouslySetInnerHTML={{ __html: parentHtml }} />
                </div>
              </If>
            </Column>
          </Row>
        </Container>
      </Body>
    </Html>
  )
}

CommentNotificationEmail.PreviewProps = {
  name: 'Dat-Sarab',
  articleTitle: 'Nachbarlicht: die neue Demo',
  preview:
    'Ich hänge gerade am Gerätepuzzle im Maschinenraum der Amaltheia – die Bauteile lassen sich partout nicht in die richtige Reihenfolge schieben.',
  html: `<p>Ich hänge gerade am Gerätepuzzle im Maschinenraum der Amaltheia – die Bauteile lassen sich partout nicht in die richtige Reihenfolge schieben. Zwei Fragen:</p>
<ul>
<li>Übersehe ich einen <strong>Hinweis</strong>?</li>
<li>Oder braucht es einen bestimmten Kniff?</li>
</ul>
<p>Ansonsten: Der kompakte Einstieg zieht einen sofort rein, großartig!</p>`,
  moderateUrl: 'https://realtroll.de/panel/pages/blog+nachbarlicht-demo',
  viewUrl: 'https://realtroll.de/panel/kommentar/pR3aXtsq7mF2/comment-7f3a2c9b1e4d8a60',
  parentName: 'Kelven',
  parentHtml:
    '<p>Die Abstimmung zwischen Geschichte und Spielmechanik ist dir wieder sehr gelungen – besonders die Schiebeaufgaben, um etwas zusammenzubauen.</p>',
} satisfies Props

export default CommentNotificationEmail
