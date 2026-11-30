OKNVROL - GitHub Pages deployment package

UPLOAD
1. Extract this ZIP on your computer.
2. Open the extracted folder and select all its CONTENTS (index.html, css, js, Slike, fonts, Porocilo, and the other HTML pages).
3. Upload those contents to the ROOT of your GitHub repository, not inside another OknVrol folder.
4. In GitHub open Settings -> Pages.
5. Set Source to Deploy from a branch, Branch to main, folder to /(root), then Save.
6. Wait for the deployment in the Actions tab.

FIXES INCLUDED
- Corrected references to the Slike folder so capitalization matches the real folder name.
- Corrected local HTML links and asset paths to match actual filenames and capitalization.
- Removed invalid ASP.NET ~/ paths and broken references to a missing css/c.css file.
- Changed Font Awesome to HTTPS.
- Removed the duplicate jQuery import.
- Corrected the PDF filename/path to an ASCII-safe filename.
- Removed Visual Studio workspace files and the local App_Data database from the public deployment.

IMPORTANT
GitHub Pages is a static hosting service. It does not execute PHP. The old Postform PHP examples were not included. The Contact and Povpraševanje forms in the HTML use mailto links; these open the visitor's email application and are not a server-side form. To collect submissions reliably, connect a hosted form service or a separate backend.
