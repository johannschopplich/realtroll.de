import type * as React from 'react'
import { createContext, useContext } from 'react'

/**
 * Flipped to true only by the precompile script. It switches `If` from the dev
 * preview (render the children) to build output (emit the markers).
 */
export const PrecompileContext = createContext(false)

/**
 * Precompile: emits a `{#name}…{:name}…{/name}` block the precompile rewrites
 * into a PHP conditional. Dev preview: renders the children when `value` is
 * truthy and `otherwise` when not, so the block mirrors its send-time behavior
 * instead of leaking the raw markers.
 */
export function If({
  name,
  value,
  otherwise = null,
  children,
}: {
  name: string
  value: unknown
  otherwise?: React.ReactNode
  children: React.ReactNode
}) {
  if (useContext(PrecompileContext)) {
    return (
      <>
        {`{#${name}}`}
        {children}
        {`{:${name}}`}
        {otherwise}
        {`{/${name}}`}
      </>
    )
  }

  return <>{value ? children : otherwise}</>
}
