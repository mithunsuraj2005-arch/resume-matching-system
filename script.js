const API_BASE = "../api/resumes/";


/*
|--------------------------------------------------------------------------
| Upload Resume
|--------------------------------------------------------------------------
*/

document
    .getElementById("uploadForm")
    .addEventListener("submit", async function (event) {

        event.preventDefault();


        const fileInput =
            document.getElementById("resume");


        const message =
            document.getElementById("uploadMessage");


        if (!fileInput.files.length) {

            message.innerHTML =
                "Please select a PDF file.";

            return;
        }


        const formData =
            new FormData();


        formData.append(
            "resume",
            fileInput.files[0]
        );


        message.innerHTML =
            "Uploading...";


        try {

            const response =
                await fetch(
                    API_BASE +
                    "upload_resume.php",
                    {
                        method: "POST",
                        body: formData
                    }
                );


            const data =
                await response.json();


            if (data.status) {

                message.className =
                    "success";

                message.innerHTML =
                    "Resume uploaded successfully: "
                    + data.data.name;

                fileInput.value = "";

            } else {

                message.className =
                    "error";

                message.innerHTML =
                    data.message;
            }


        } catch (error) {

            message.className =
                "error";

            message.innerHTML =
                "Something went wrong.";
        }

    });


/*
|--------------------------------------------------------------------------
| Find Matching Resumes
|--------------------------------------------------------------------------
*/

async function findMatches()
{
    const jobDescription =
        document.getElementById(
            "jobDescription"
        ).value.trim();


    const results =
        document.getElementById(
            "results"
        );


    if (!jobDescription) {

        results.innerHTML =
            "<p class='error'>Please enter a job description.</p>";

        return;
    }


    results.innerHTML =
        "<p>Searching resumes...</p>";


    try {

        const response =
            await fetch(
                API_BASE +
                "match_resumes.php",
                {
                    method: "POST",

                    headers: {
                        "Content-Type":
                            "application/json"
                    },

                    body: JSON.stringify({

                        job_description:
                            jobDescription
                    })
                }
            );


        const data =
            await response.json();


        if (!data.status) {

            results.innerHTML =
                "<p class='error'>"
                + data.message
                + "</p>";

            return;
        }


       if (!Array.isArray(data.matches) || data.matches.length === 0) {

            results.innerHTML =
                "<p>No resumes found.</p>";

            return;
        }


        let html = "";


        html += `
            <p>
                <strong>
                    ${data.total_resumes_checked}
                </strong>
                resumes checked
            </p>
        `;


        html += `
            <p>
                Required skills:
                <strong>
                    ${data.required_skills.join(", ")}
                </strong>
            </p>
        `;


        data.matches.forEach(
            function (candidate, index) {

                html += `

                    <div class="candidate">

                        <h3>
                            #${index + 1}
                            ${escapeHtml(candidate.name)}
                        </h3>

                        <div class="score">
                            ${candidate.match_score}% Match
                        </div>

                        <p>
                            <strong>Email:</strong>
                            ${escapeHtml(candidate.email)}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            ${escapeHtml(candidate.phone)}
                        </p>

                        <p class="skills">

                            <strong>Skills:</strong>

                            ${candidate.skills
                                .map(skill =>
                                    escapeHtml(skill)
                                )
                                .join(", ")
                            }

                        </p>

                        <p class="matched">

                            Matched Skills:

                            ${candidate.matched_skills
                                .map(skill =>
                                    escapeHtml(skill)
                                )
                                .join(", ")
                            }

                        </p>

                        <p>

                            <strong>
                                Experience:
                            </strong>

                            ${candidate.experience}
                            years

                        </p>

                        <p>

                            <strong>
                                Education:
                            </strong>

                            ${escapeHtml(
                                candidate.education
                            )}

                        </p>

                    </div>

                `;
            }
        );


        results.innerHTML = html;


    } catch (error) {

        console.error(error);

        results.innerHTML =
            "<p class='error'>"
            + "Something went wrong."
            + "</p>";
    }
}


/*
|--------------------------------------------------------------------------
| Prevent HTML injection
|--------------------------------------------------------------------------
*/

function escapeHtml(value)
{
    if (value === null ||
        value === undefined) {

        return "";
    }


    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}