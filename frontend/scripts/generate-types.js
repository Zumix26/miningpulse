#!/usr/bin/env node

/**
 * Script to fetch OpenAPI documentation and generate TypeScript types
 *
 * Usage:
 *   node scripts/generate-types.js
 *   node scripts/generate-types.js --url http://localhost:8000/docs?api-docs.json
 *   node scripts/generate-types.js --file openapi.json
 */

import { spawn } from 'child_process'
import { writeFile } from 'fs/promises'
import { resolve, dirname } from 'path'
import { fileURLToPath } from 'url'

const __filename = fileURLToPath(import.meta.url)
const __dirname = dirname(__filename)
const projectRoot = resolve(__dirname, '..')

// Parse command line arguments
const args = process.argv.slice(2)
const urlArg = args.find(arg => arg.startsWith('--url='))
const fileArg = args.find(arg => arg.startsWith('--file='))

const API_URL = urlArg ? urlArg.split('=')[1] : 'http://127.0.0.1:8000/docs?api-docs.json'
const LOCAL_FILE = fileArg ? fileArg.split('=')[1] : resolve(projectRoot, 'openapi.json')
const OUTPUT_FILE = resolve(projectRoot, 'src/types/api.types.ts')

console.log('🔧 API Type Generator')
console.log('━'.repeat(50))

/**
 * Fetch OpenAPI spec from URL
 */
async function fetchApiDocs() {
  console.log(`📡 Fetching API documentation from: ${API_URL}`)

  try {
    const response = await fetch(API_URL)

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}: ${response.statusText}`)
    }

    const data = await response.json()

    // Save to local file
    await writeFile(LOCAL_FILE, JSON.stringify(data, null, 2))
    console.log(`✅ API documentation saved to: ${LOCAL_FILE}`)

    return true
  } catch (error) {
    console.error(`❌ Failed to fetch API documentation:`, error.message)
    return false
  }
}

/**
 * Generate TypeScript types using openapi-typescript
 */
function generateTypes(sourceFile) {
  console.log(`\n🔨 Generating TypeScript types...`)
  console.log(`📄 Source: ${sourceFile}`)
  console.log(`📝 Output: ${OUTPUT_FILE}`)

  return new Promise((resolve, reject) => {
    const child = spawn('npx', [
      'openapi-typescript',
      sourceFile,
      '-o',
      OUTPUT_FILE
    ], {
      stdio: 'inherit',
      cwd: projectRoot,
      shell: true  // Fix for Windows
    })

    child.on('close', (code) => {
      if (code === 0) {
        console.log(`\n✅ TypeScript types generated successfully!`)
        console.log(`📁 Location: ${OUTPUT_FILE}`)
        resolve()
      } else {
        reject(new Error(`Type generation failed with exit code ${code}`))
      }
    })

    child.on('error', (error) => {
      reject(error)
    })
  })
}

/**
 * Main execution
 */
async function main() {
  try {
    // Step 1: Fetch API docs
    const fetchSuccess = await fetchApiDocs()

    if (!fetchSuccess) {
      console.log(`\n⚠️  Could not fetch from API. Checking for local file...`)

      try {
        await import('fs').then(fs => fs.promises.access(LOCAL_FILE))
        console.log(`✅ Found local file: ${LOCAL_FILE}`)
      } catch {
        console.error(`\n❌ No local file found. Please:`)
        console.error(`   1. Make sure your API server is running`)
        console.error(`   2. Or manually download the OpenAPI spec to: ${LOCAL_FILE}`)
        process.exit(1)
      }
    }

    // Step 2: Generate types from local file
    await generateTypes(LOCAL_FILE)

    console.log(`\n✨ Done! You can now import types from '@/types/api.types'`)

  } catch (error) {
    console.error(`\n❌ Error:`, error.message)
    process.exit(1)
  }
}

main()
