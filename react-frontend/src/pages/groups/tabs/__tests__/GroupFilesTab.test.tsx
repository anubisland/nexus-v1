// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

/**
 * Tests for GroupFilesTab (file listing, folders, upload controls)
 */

import { describe, it, expect, vi, beforeEach } from 'vitest';
import { render, screen, waitFor } from '@/test/test-utils';

vi.mock('react-i18next', () => ({
  initReactI18next: { type: '3rdParty', init: () => {} },
  useTranslation: () => ({
    t: (key: string, fallback?: unknown) => (typeof fallback === 'string' ? fallback : key),
  }),
}));

vi.mock('@/lib/api', () => ({
  api: {
    get: vi.fn(),
    upload: vi.fn(),
    delete: vi.fn(),
  },
}));
vi.mock('@/lib/logger', () => ({ logError: vi.fn() }));

import { api } from '@/lib/api';
import { GroupFilesTab } from '../GroupFilesTab';

const mockFile = {
  id: 5,
  group_id: 1,
  file_name: 'meeting-notes.pdf',
  file_path: '/uploads/meeting-notes.pdf',
  file_type: 'application/pdf',
  file_size: 2048,
  uploaded_by: 9,
  uploader_name: 'Alice Admin',
  uploader_avatar: null,
  folder: null,
  description: null,
  created_at: '2026-01-01T10:00:00Z',
};

function mockApi(items: unknown[], folders: unknown[] = []) {
  vi.mocked(api.get).mockImplementation((url: string) => {
    if (url.includes('/files/folders')) {
      return Promise.resolve({ success: true, data: folders });
    }
    return Promise.resolve({ success: true, data: { items, cursor: null, has_more: false } });
  });
}

describe('GroupFilesTab', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('loads files and folders for the given group', async () => {
    mockApi([]);
    render(<GroupFilesTab groupId={7} isAdmin={false} />);
    await waitFor(() => {
      expect(api.get).toHaveBeenCalledWith(expect.stringContaining('/v2/groups/7/files?'));
    });
    expect(api.get).toHaveBeenCalledWith('/v2/groups/7/files/folders');
  });

  it('shows the empty state when the group has no files', async () => {
    mockApi([]);
    render(<GroupFilesTab groupId={1} isAdmin={false} />);
    expect(await screen.findByText('No files yet')).toBeInTheDocument();
  });

  it('renders file names and uploader when files exist', async () => {
    mockApi([mockFile]);
    render(<GroupFilesTab groupId={1} isAdmin={false} />);
    expect(await screen.findByText('meeting-notes.pdf')).toBeInTheDocument();
    expect(screen.getByText('Alice Admin')).toBeInTheDocument();
    expect(screen.getByText('2.0 KB')).toBeInTheDocument();
  });

  it('shows the upload button for members', async () => {
    mockApi([]);
    render(<GroupFilesTab groupId={1} isAdmin={false} isMember />);
    expect(await screen.findByText('Upload File')).toBeInTheDocument();
  });

  it('hides the upload button for non-members', async () => {
    mockApi([]);
    render(<GroupFilesTab groupId={1} isAdmin={false} isMember={false} />);
    await screen.findByText('No files yet');
    expect(screen.queryByText('Upload File')).not.toBeInTheDocument();
  });
});
