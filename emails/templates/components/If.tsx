import type * as React from 'react'
import { createContext, useContext } from 'react'

/**
 * Flipped to true only by the precompile script. It switches `If` from the dev
 * preview (render the children) to build output (emit the markers).
 */
export const PrecompileContext = createContext(false)

/** Emits markers that the precompile script rewrites into a PHP conditional. */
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
        {otherwise !== null && (
          <>
            {`{:${name}}`}
            {otherwise}
          </>
        )}
        {`{/${name}}`}
      </>
    )
  }

  return <>{value ? children : otherwise}</>
}
