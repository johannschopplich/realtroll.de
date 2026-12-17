import {
  Body,
  Button,
  Column,
  Container,
  Head,
  Heading,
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
  surface: '#ffffff',
  background: '#f7f5f2',
  primary: '#975529',
  primaryDark: '#5d2f0e', // `--un-color-primary-700`
  text: '#1c1917', // stone-900
  secondary: '#44403b', // stone-700
  border: '#d6d3d1', // stone-300
  quoteBorder: '#a6a09b', // stone-400
}

// The sanitized comment markup carries neither classes nor inline styles.
const css = `
.comment p, .comment ul, .comment ol, .comment blockquote, .comment pre { margin: 0 0 1em; }
.comment > :last-child, .comment blockquote > :last-child { margin-bottom: 0 !important; }
.comment pre { white-space: pre-wrap; }
.comment hr { margin: 0 0 1em; border: 0; border-top: 1px solid ${color.border}; }
.comment ul, .comment ol { padding-left: 1.4em; }
.comment li { margin-bottom: 0.35em; }
.comment li > ul, .comment li > ol { margin: 0.35em 0 0; }
.comment li > ul + *, .comment li > ol + * { margin-top: 1em; }
.comment blockquote { padding-left: 1em; border-left: 3px solid ${color.quoteBorder}; font-style: italic; }
.comment a { color: inherit; text-decoration: underline; }
@media (max-width: 600px) {
  .frame { padding: 16px 8px !important; }
  .panel { padding: 40px 16px !important; }
  .quote { padding: 16px 16px 16px 15px !important; }
  .box { padding: 16px !important; }
}
`

export const CommentNotificationEmailProps = [
  'name',
  'articleTitle',
  'preview',
  'commentHtml',
  'moderateUrl',
  'viewUrl',
  'parentName',
  'parentExcerpt',
] as const

type Props = Record<(typeof CommentNotificationEmailProps)[number], string>

export function CommentNotificationEmail({
  name,
  articleTitle,
  preview,
  commentHtml,
  moderateUrl,
  viewUrl,
  parentName,
  parentExcerpt,
}: Props) {
  return (
    <Html lang="de">
      <Head>
        <style dangerouslySetInnerHTML={{ __html: css }} />
      </Head>
      {/* Preheader: the inbox line previews the actual comment, not the subject. */}
      <Preview>{preview}</Preview>
      <Body style={{ margin: 0, backgroundColor: color.surface }}>
        <Container style={{ maxWidth: '640px', margin: '0 auto', fontFamily, color: color.text }}>
          <Row>
            <Column className="frame" style={{ padding: '16px 24px' }}>
              <Row>
                <Column style={{ padding: '7px 0 19px 24px' }}>
                  <Img
                    src={logoUrl}
                    width={24}
                    height={24}
                    alt="realtroll.de"
                    style={{ display: 'block' }}
                  />
                </Column>
                <Column align="right" style={{ padding: '7px 24px 19px 0' }}>
                  <Text
                    style={{
                      margin: 0,
                      fontSize: '13px',
                      lineHeight: '1.5',
                      color: color.secondary,
                    }}
                  >
                    Kommentare
                  </Text>
                </Column>
              </Row>

              <Row>
                <Column
                  className="panel"
                  style={{ padding: '64px 40px', backgroundColor: color.background }}
                >
                  <Heading
                    as="h1"
                    style={{
                      margin: 0,
                      fontSize: '28px',
                      fontWeight: 600,
                      lineHeight: '1.3',
                      letterSpacing: '-0.084px',
                      wordBreak: 'break-word',
                    }}
                  >
                    {name} hat{' '}
                    <If name="parentName" value={parentName} otherwise="kommentiert">
                      geantwortet
                    </If>
                  </Heading>
                  <Text
                    style={{
                      margin: '8px 0 32px',
                      fontSize: '16px',
                      lineHeight: '1.5',
                      color: color.secondary,
                    }}
                  >
                    zu „{articleTitle}“
                  </Text>

                  {/* The thread opener, not necessarily the comment being answered. The
                      top border of the box below closes it. */}
                  <If name="parentName" value={parentName}>
                    <Row>
                      <Column
                        className="quote"
                        style={{
                          padding: '16px 24px 16px 23px',
                          backgroundColor: color.background,
                          border: `1px solid ${color.border}`,
                          borderBottom: 0,
                          borderLeft: `2px solid ${color.primary}`,
                          fontSize: '14px',
                          lineHeight: '1.5',
                          wordBreak: 'break-word',
                        }}
                      >
                        <strong style={{ fontWeight: 600 }}>{parentName}</strong>
                        <br />
                        {parentExcerpt}
                      </Column>
                    </Row>
                  </If>
                  <Row>
                    <Column
                      className="box"
                      style={{
                        padding: '24px',
                        backgroundColor: color.surface,
                        border: `1px solid ${color.border}`,
                      }}
                    >
                      <div
                        className="comment"
                        style={{ fontSize: '16px', lineHeight: '1.6', wordBreak: 'break-word' }}
                        dangerouslySetInnerHTML={{ __html: commentHtml }}
                      />
                    </Column>
                  </Row>

                  <div style={{ marginTop: '32px' }}>
                    <Button
                      href={viewUrl}
                      style={{
                        marginRight: '20px',
                        padding: '12px 18px',
                        backgroundColor: color.primary,
                        border: `2px solid ${color.primaryDark}`,
                        color: '#ffffff',
                        fontSize: '16px',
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
                        fontSize: '16px',
                        color: color.text,
                        textDecoration: 'underline',
                        verticalAlign: 'middle',
                      }}
                    >
                      Im Panel moderieren
                    </Link>
                  </div>
                </Column>
              </Row>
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
  commentHtml: `<p>Ich hänge gerade am Gerätepuzzle im Maschinenraum der Amaltheia – die Bauteile lassen sich partout nicht in die richtige Reihenfolge schieben. Zwei Fragen:</p>
<ul>
<li>Übersehe ich einen <strong>Hinweis</strong>?</li>
<li>Oder braucht es einen bestimmten Kniff?</li>
</ul>
<p>Ansonsten: Der kompakte Einstieg zieht einen sofort rein, großartig!</p>`,
  moderateUrl: 'https://realtroll.de/panel/pages/blog+nachbarlicht-demo',
  viewUrl: 'https://realtroll.de/panel/kommentar/pR3aXtsq7mF2/comment-7f3a2c9b1e4d8a60',
  parentName: 'Kelven',
  parentExcerpt:
    'Die Abstimmung zwischen Geschichte und Spielmechanik ist dir wieder sehr gelungen – besonders die Schiebeaufgaben, um etwas zusammenzubauen.',
} satisfies Props

export default CommentNotificationEmail
